<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\VehicleModel;
use App\Models\Segment;
use App\Models\Transmission;
use App\Models\FuelType;
use App\Models\DealerLocation;
use App\Models\Company;

class VehicleModelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get related entities
        $segments = Segment::all();
        $transmissions = Transmission::all();
        $fuelTypes = FuelType::all();
        $dealerLocations = DealerLocation::all();
        $companies = Company::all();

        if ($segments->isEmpty() || $transmissions->isEmpty() || $fuelTypes->isEmpty() || 
            $dealerLocations->isEmpty() || $companies->isEmpty()) {
            $this->command->error('Required entities not found. Please run other seeders first.');
            return;
        }

        $vehicleModels = [
            [
                'name' => 'XUV700',
                'segment_id' => $segments->where('name', 'Personal Vehicle')->first()->id,
                'status' => 'active'
            ],
            [
                'name' => 'Scorpio N',
                'segment_id' => $segments->where('name', 'Personal Vehicle')->first()->id,
                'status' => 'active'
            ],
            [
                'name' => 'XUV400',
                'segment_id' => $segments->where('name', 'Electric Vehicle')->first()->id,
                'status' => 'active'
            ],
            [
                'name' => 'Bolero',
                'segment_id' => $segments->where('name', 'Commercial Vehicle')->first()->id,
                'status' => 'active'
            ],
            [
                'name' => 'Thar',
                'segment_id' => $segments->where('name', 'Personal Vehicle')->first()->id,
                'status' => 'active'
            ],
        ];

        foreach ($vehicleModels as $modelData) {
            // Create the vehicle model
            $model = VehicleModel::updateOrCreate(
                ['name' => $modelData['name']],
                [
                    'segment_id' => $modelData['segment_id'],
                    'status' => $modelData['status']
                ]
            );

            // Attach transmissions (random 1-2)
            $selectedTransmissions = $transmissions->random(rand(1, min(2, $transmissions->count())));
            $model->transmissions()->sync($selectedTransmissions->pluck('id'));

            // Attach fuel types (random 1-2, EVs get specific fuel types)
            if ($modelData['name'] === 'XUV400') {
                // Electric vehicle
                $selectedFuelTypes = $fuelTypes->where('name', 'Electric')->pluck('id');
                if ($selectedFuelTypes->isEmpty()) {
                    $selectedFuelTypes = $fuelTypes->random(1)->pluck('id');
                }
            } else {
                $selectedFuelTypes = $fuelTypes->random(rand(1, min(2, $fuelTypes->count())))->pluck('id');
            }
            $model->fuelTypes()->sync($selectedFuelTypes);

            // Attach dealer locations (random 2-4)
            $selectedLocations = $dealerLocations->random(rand(2, min(4, $dealerLocations->count())));
            $model->dealerLocations()->sync($selectedLocations->pluck('id'));

            // Attach companies (random 1-2)
            $selectedCompanies = $companies->random(rand(1, min(2, $companies->count())));
            $model->companies()->sync($selectedCompanies->pluck('id'));

            $this->command->info("Created vehicle model: {$model->name}");
        }

        $this->command->info('Vehicle Model seeder completed successfully.');
    }
}