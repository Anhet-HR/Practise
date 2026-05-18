<div class="row">
    <!-- Contact Information -->
    <div class="col-md-6">
        <h6 class="mb-3">Contact Information</h6>
        <table class="table table-borderless">
            <tr>
                <td class="fw-bold" width="150">Name:</td>
                <td>{{ $lead->first_name }} {{ $lead->last_name }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Mobile Number:</td>
                <td>{{ $lead->mobile_no ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Company:</td>
                <td>{{ $lead->company?->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Email:</td>
                <td>{{ $lead->email ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Gender:</td>
                <td>{{ $lead->gender ? ucfirst($lead->gender) : '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Age Group:</td>
                <td>{{ $lead->age_group ? str_replace('_', ' ', ucwords($lead->age_group, '_')) : '-' }}</td>
            </tr>
        </table>
    </div>

    <!-- Address Information -->
    <div class="col-md-6">
        <h6 class="mb-3">Address Information</h6>
        <table class="table table-borderless">
            <tr>
                <td class="fw-bold" width="150">City:</td>
                <td>{{ $lead->city ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">District:</td>
                <td>{{ $lead->district ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">State:</td>
                <td>{{ $lead->state ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Pincode:</td>
                <td>{{ $lead->pincode ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Country:</td>
                <td>{{ $lead->country ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <!-- Lead Details -->
    <div class="col-md-6 mt-3">
        <h6 class="mb-3">Lead Details</h6>
        <table class="table table-borderless">
            <tr>
                <td class="fw-bold" width="150">Lead Type:</td>
                <td>{{ $lead->leadType->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Lead Source:</td>
                <td>{{ $lead->leadSource->campaign ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Lead Stage:</td>
                <td>
                    @if($lead->leadStatus)
                        <span class="badge bg-label-primary">{{ $lead->leadStatus->name }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="fw-bold">Lead Response:</td>
                <td>
                    @if($lead->leadResponse)
                        {{ $lead->leadResponse->response }}
                        @if($lead->leadResponse->leadStatus)
                            ({{ $lead->leadResponse->leadStatus->name }})
                        @endif
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <td class="fw-bold">Enquiry Type:</td>
                <td>{{ $lead->enquiryType->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Test Drive Scheduled:</td>
                <td>{{ $lead->test_drive_at ? $lead->test_drive_at->format('d/m/Y H:i') : '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Next Follow Up:</td>
                <td>{{ $lead->next_follow_up ? $lead->next_follow_up->format('d/m/Y') : '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Tele-caller:</td>
                <td>
                    @php $teleCaller = $lead->primaryTeleCaller(); @endphp
                    @if($teleCaller)
                        {{ $teleCaller->name }}
                        @if($teleCaller->email)
                            <small class="text-muted">({{ $teleCaller->email }})</small>
                        @endif
                    @else
                        <span class="text-muted">Unassigned</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="fw-bold">Sales Consultant:</td>
                <td>
                    @php $salesConsultant = $lead->primarySalesConsultant(); @endphp
                    @if($salesConsultant)
                        {{ $salesConsultant->name }}
                        @if($salesConsultant->email)
                            <small class="text-muted">({{ $salesConsultant->email }})</small>
                        @endif
                    @else
                        <span class="text-muted">Not assigned</span>
                    @endif
                </td>
            </tr>
            @if($lead->location)
            <tr>
                <td class="fw-bold">Location:</td>
                <td>{{ $lead->location->name ?? '-' }}</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Additional Information -->
    <div class="col-md-6 mt-3">
        <h6 class="mb-3">Additional Information</h6>
        <table class="table table-borderless">
            <tr>
                <td class="fw-bold" width="150">Additional Comments:</td>
                <td>{{ $lead->additional_comments ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Created By:</td>
                <td>{{ $lead->creator->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Created At:</td>
                <td>{{ $lead->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Last Updated:</td>
                <td>{{ $lead->updated_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
    </div>
</div>
