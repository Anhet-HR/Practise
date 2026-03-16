<?php

namespace App\Jobs;

use App\Models\CustomLog;
use App\Models\EnquiryType;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\VehicleModel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProcessLeadImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $path;
    protected string $batchId;
    protected int $createdBy;

    public function __construct(string $path, string $batchId, int $createdBy)
    {
        $this->path = $path;
        $this->batchId = $batchId;
        $this->createdBy = $createdBy;
    }

    public function handle(): void
    {
        $fullPath = Storage::path($this->path);

        if (!is_readable($fullPath)) {
            CustomLog::create([
                'context' => 'lead_import',
                'level' => 'error',
                'message' => 'Unable to read uploaded file for lead import',
                'data' => ['batch_id' => $this->batchId, 'path' => $this->path],
            ]);
            return;
        }

        $handle = fopen($fullPath, 'r');
        if ($handle === false) {
            CustomLog::create([
                'context' => 'lead_import',
                'level' => 'error',
                'message' => 'Unable to open uploaded file for lead import',
                'data' => ['batch_id' => $this->batchId, 'path' => $this->path],
            ]);
            return;
        }

        $expectedHeader = [
            'enquiry_type',
            'lead_source',
            'first_name',
            'last_name',
            'mobile_no',
            'email',
            'city',
            'vehicle_model',
        ];

        $header = null;
        while (($header = fgetcsv($handle, 0, ',')) !== false) {
            $trimmed = array_filter(array_map('trim', $header), fn($v) => $v !== '');
            if (count($trimmed) === 0) {
                continue;
            }
            $header = array_map('trim', $header);
            break;
        }

        if ($header === null) {
            fclose($handle);
            CustomLog::create([
                'context' => 'lead_import',
                'level' => 'error',
                'message' => 'The uploaded file is empty or has no header row.',
                'data' => ['batch_id' => $this->batchId, 'path' => $this->path],
            ]);
            return;
        }

        if ($header !== $expectedHeader) {
            fclose($handle);
            CustomLog::create([
                'context' => 'lead_import',
                'level' => 'error',
                'message' => 'Header mismatch. Please use the provided sample CSV template.',
                'data' => [
                    'batch_id' => $this->batchId,
                    'path' => $this->path,
                    'received_header' => $header,
                    'expected_header' => $expectedHeader,
                ],
            ]);
            return;
        }

        $rowNumber = 1;
        $inserted = 0;
        $duplicates = 0;
        $invalid = 0;

        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $rowNumber++;

            if ($row === [null] || count(array_filter($row, fn($v) => trim((string) $v) !== '')) === 0) {
                continue;
            }

            if (count($row) < count($expectedHeader)) {
                $row = array_pad($row, count($expectedHeader), null);
            }
            $row = array_slice($row, 0, count($expectedHeader));
            $data = array_combine($expectedHeader, $row);
            $data = array_map(fn($v) => is_string($v) ? trim($v) : $v, $data);

            $validator = Validator::make($data, [
                'enquiry_type' => 'required|string|max:255',
                'lead_source'  => 'required|string|max:255',
                'first_name'   => 'required|string|max:255',
                'last_name'    => 'nullable|string|max:255',
                'mobile_no'    => 'required|string|max:20',
                'email'        => 'nullable|email|max:255',
                'city'         => 'nullable|string|max:100',
                'vehicle_model' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                $invalid++;
                CustomLog::create([
                    'context' => 'lead_import',
                    'level' => 'warning',
                    'message' => 'Skipped invalid row during lead import',
                    'data' => [
                        'batch_id' => $this->batchId,
                        'row_number' => $rowNumber,
                        'row' => $data,
                        'errors' => $validator->errors()->all(),
                    ],
                ]);
                continue;
            }

            // Resolve enquiry_type name → ID
            $enquiryType = EnquiryType::whereRaw('LOWER(name) = ?', [strtolower($data['enquiry_type'])])->first();
            if (!$enquiryType) {
                $invalid++;
                CustomLog::create([
                    'context' => 'lead_import',
                    'level' => 'warning',
                    'message' => 'Skipped row: enquiry type not found',
                    'data' => [
                        'batch_id' => $this->batchId,
                        'row_number' => $rowNumber,
                        'row' => $data,
                        'errors' => ["Enquiry type '{$data['enquiry_type']}' not found. Use a valid enquiry type name."],
                    ],
                ]);
                continue;
            }

            // Resolve lead_source name → ID
            $leadSource = LeadSource::whereRaw('LOWER(name) = ?', [strtolower($data['lead_source'])])->first();
            if (!$leadSource) {
                $invalid++;
                CustomLog::create([
                    'context' => 'lead_import',
                    'level' => 'warning',
                    'message' => 'Skipped row: lead source not found',
                    'data' => [
                        'batch_id' => $this->batchId,
                        'row_number' => $rowNumber,
                        'row' => $data,
                        'errors' => ["Lead source '{$data['lead_source']}' not found. Use a valid lead source name."],
                    ],
                ]);
                continue;
            }

            // Resolve vehicle_model name → ID (nullable)
            $vehicleModelId = null;
            if (!empty($data['vehicle_model'])) {
                $vehicleModel = VehicleModel::whereRaw('LOWER(name) = ?', [strtolower($data['vehicle_model'])])->first();
                if (!$vehicleModel) {
                    $invalid++;
                    CustomLog::create([
                        'context' => 'lead_import',
                        'level' => 'warning',
                        'message' => 'Skipped row: vehicle model not found',
                        'data' => [
                            'batch_id' => $this->batchId,
                            'row_number' => $rowNumber,
                            'row' => $data,
                            'errors' => ["Vehicle model '{$data['vehicle_model']}' not found. Use a valid vehicle model name or leave blank."],
                        ],
                    ]);
                    continue;
                }
                $vehicleModelId = $vehicleModel->id;
            }

            // Duplicate check by mobile_no
            if (Lead::where('mobile_no', $data['mobile_no'])->exists()) {
                $duplicates++;
                CustomLog::create([
                    'context' => 'lead_import',
                    'level' => 'warning',
                    'message' => 'Skipped duplicate lead during import',
                    'data' => [
                        'batch_id' => $this->batchId,
                        'row_number' => $rowNumber,
                        'row' => $data,
                        'errors' => ["A lead with mobile number '{$data['mobile_no']}' already exists. Row skipped."],
                    ],
                ]);
                continue;
            }

            Lead::create([
                'first_name'      => $data['first_name'],
                'last_name'       => $data['last_name'] ?? null,
                'mobile_no'       => $data['mobile_no'],
                'email'           => $data['email'] ?? null,
                'city'            => $data['city'] ?? null,
                'enquiry_type_id' => $enquiryType->id,
                'lead_source_id'  => $leadSource->id,
                'vehicle_model_id' => $vehicleModelId,
                'created_by'      => $this->createdBy,
                'status'          => 'active',
            ]);
            $inserted++;
        }

        fclose($handle);

        $totalProcessed = $inserted + $duplicates + $invalid;
        $message = "Import completed. Processed {$totalProcessed} rows. Inserted {$inserted} leads.";
        if ($duplicates > 0) {
            $message .= " Skipped {$duplicates} duplicate rows.";
        }
        if ($invalid > 0) {
            $message .= " Skipped {$invalid} invalid rows.";
        }

        CustomLog::create([
            'context' => 'lead_import',
            'level' => 'info',
            'message' => $message,
            'data' => [
                'batch_id' => $this->batchId,
                'inserted' => $inserted,
                'duplicates' => $duplicates,
                'invalid' => $invalid,
                'total_processed' => $totalProcessed,
            ],
        ]);
    }
}
