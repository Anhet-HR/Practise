@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Lead')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
  <span class="text-muted fw-light">Leads /</span> Edit Lead
</h4>

<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Lead Information</h5>
                <a href="{{ route('leads.show', $lead->id) }}" class="btn btn-secondary btn-sm">
                    <i class='bx bx-arrow-back'></i> Back to Lead
                </a>
            </div>
            <div class="card-body">
                <!-- Progress Indicator -->
                <div class="wizard-progress mb-4">
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" role="progressbar" id="wizardProgressBar" style="width: 20%"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <small class="wizard-step" data-step="1"><strong>1. Customer</strong></small>
                        <small class="wizard-step" data-step="2">2. Additional</small>
                        <small class="wizard-step" data-step="3">3. Enquiry</small>
                        <small class="wizard-step" data-step="4">4. Purchase</small>
                        <small class="wizard-step" data-step="5">5. Assignment</small>
                    </div>
                </div>

                <form action="{{ route('leads.update', $lead->id) }}" method="POST" id="leadWizardForm">
                    @csrf
                    @method('PUT')

                    <!-- Page 1: Customer Details -->
                    <div class="wizard-page" id="page1">
                        <h5 class="mb-3">Customer Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror" 
                                       value="{{ old('first_name', $lead->first_name) }}" placeholder="Enter first name" required>
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                                       value="{{ old('last_name', $lead->last_name) }}" placeholder="Enter last name" required>
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" name="mobile_no" class="form-control @error('mobile_no') is-invalid @enderror" 
                                       value="{{ old('mobile_no', $lead->mobile_no) }}" placeholder="Enter mobile number" required>
                                @error('mobile_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email', $lead->email) }}" placeholder="Enter email address">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Page 2: Additional Details -->
                    <div class="wizard-page" id="page2" style="display: none;">
                        <h5 class="mb-3">Additional Details</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Gender</label>
                                <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $lead->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $lead->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $lead->gender) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Age Group</label>
                                <select name="age_group" class="form-select @error('age_group') is-invalid @enderror">
                                    <option value="">Select Age Group</option>
                                    <option value="under_30" {{ old('age_group', $lead->age_group) == 'under_30' ? 'selected' : '' }}>Under 30</option>
                                    <option value="30_to_40" {{ old('age_group', $lead->age_group) == '30_to_40' ? 'selected' : '' }}>30 to 40</option>
                                    <option value="above_40" {{ old('age_group', $lead->age_group) == 'above_40' ? 'selected' : '' }}>Above 40</option>
                                </select>
                                @error('age_group')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Customer Type</label>
                                <select name="customer_type" class="form-select @error('customer_type') is-invalid @enderror">
                                    <option value="">Select Type</option>
                                    <option value="individual" {{ old('customer_type', $lead->customer_type) == 'individual' ? 'selected' : '' }}>Individual</option>
                                    <option value="corporate" {{ old('customer_type', $lead->customer_type) == 'corporate' ? 'selected' : '' }}>Corporate</option>
                                </select>
                                @error('customer_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Occupation Type</label>
                                <select name="occupation_type" class="form-select @error('occupation_type') is-invalid @enderror">
                                    <option value="">Select Occupation</option>
                                    @foreach($occupationTypes as $occupation)
                                        <option value="{{ $occupation }}" {{ old('occupation_type', $lead->occupation_type) == $occupation ? 'selected' : '' }}>
                                            {{ $occupation }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('occupation_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" 
                                       value="{{ old('city', $lead->city) }}" placeholder="Enter city">
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">District</label>
                                <input type="text" name="district" class="form-control @error('district') is-invalid @enderror" 
                                       value="{{ old('district', $lead->district) }}" placeholder="Enter district">
                                @error('district')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">State</label>
                                <input type="text" name="state" class="form-control @error('state') is-invalid @enderror" 
                                       value="{{ old('state', $lead->state) }}" placeholder="Enter state">
                                @error('state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Pincode</label>
                                <input type="text" name="pincode" class="form-control @error('pincode') is-invalid @enderror" 
                                       value="{{ old('pincode', $lead->pincode) }}" placeholder="Enter pincode">
                                @error('pincode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" class="form-control @error('country') is-invalid @enderror" 
                                       value="{{ old('country', $lead->country ?? 'India') }}" placeholder="Enter country">
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Page 3: Enquiry Details -->
                    <div class="wizard-page" id="page3" style="display: none;">
                        <h5 class="mb-3">Enquiry Details</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Enquiry Type</label>
                                <select name="enquiry_type_id" class="form-select @error('enquiry_type_id') is-invalid @enderror">
                                    <option value="">Select Enquiry Type</option>
                                    @foreach($enquiryTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('enquiry_type_id', $lead->enquiry_type_id) == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('enquiry_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Lead Source</label>
                                <select name="lead_source_id" class="form-select @error('lead_source_id') is-invalid @enderror">
                                    <option value="">Select Source</option>
                                    @foreach($leadSources as $source)
                                        <option value="{{ $source->id }}" {{ old('lead_source_id', $lead->lead_source_id) == $source->id ? 'selected' : '' }}>
                                            {{ $source->campaign }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lead_source_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Lead Type</label>
                                <select name="lead_type_id" class="form-select @error('lead_type_id') is-invalid @enderror">
                                    <option value="">Select Type</option>
                                    @foreach($leadTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('lead_type_id', $lead->lead_type_id) == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lead_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Lead Status</label>
                                <select name="lead_status_id" class="form-select @error('lead_status_id') is-invalid @enderror">
                                    <option value="">Select Status</option>
                                    @foreach($leadStatuses as $status)
                                        <option value="{{ $status->id }}" {{ old('lead_status_id', $lead->lead_status_id) == $status->id ? 'selected' : '' }}>
                                            {{ $status->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lead_status_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Segment</label>
                                <select name="segment_id" id="segment_id" class="form-select @error('segment_id') is-invalid @enderror">
                                    <option value="">Select Segment</option>
                                    @foreach($segments as $segment)
                                        <option value="{{ $segment->id }}" {{ old('segment_id', $lead->segment_id) == $segment->id ? 'selected' : '' }}>
                                            {{ $segment->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('segment_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Sub Segment</label>
                                <select name="sub_segment_id" id="sub_segment_id" class="form-select @error('sub_segment_id') is-invalid @enderror">
                                    <option value="">Select Sub Segment</option>
                                    @foreach($subSegments as $subSegment)
                                        <option value="{{ $subSegment->id }}" {{ old('sub_segment_id', $lead->sub_segment_id) == $subSegment->id ? 'selected' : '' }}>
                                            {{ $subSegment->subsegment_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sub_segment_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Model</label>
                                <select name="vehicle_model_id" id="vehicle_model_id" class="form-select @error('vehicle_model_id') is-invalid @enderror">
                                    <option value="">Select Model</option>
                                    @foreach($vehicleModels as $model)
                                        <option value="{{ $model->id }}" {{ old('vehicle_model_id', $lead->vehicle_model_id) == $model->id ? 'selected' : '' }}>
                                            {{ $model->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vehicle_model_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                                       value="{{ old('quantity', $lead->quantity ?? 1) }}" min="1" placeholder="Enter quantity">
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Variants</label>
                                <select name="variant_ids[]" id="variant_ids" class="form-select @error('variant_ids') is-invalid @enderror" multiple>
                                    @foreach($variants as $variant)
                                        <option value="{{ $variant->id }}" {{ in_array($variant->id, old('variant_ids', $lead->variants->pluck('id')->toArray())) ? 'selected' : '' }}>
                                            {{ $variant->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('variant_ids')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Fuel Types</label>
                                <select name="fuel_type_ids[]" id="fuel_type_ids" class="form-select @error('fuel_type_ids') is-invalid @enderror" multiple>
                                    @php
                                        $selectedFuelTypes = old('fuel_type_ids', $lead->fuelTypes->pluck('id')->toArray());
                                    @endphp
                                </select>
                                @error('fuel_type_ids')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Transmissions</label>
                                <select name="transmission_ids[]" id="transmission_ids" class="form-select @error('transmission_ids') is-invalid @enderror" multiple>
                                    @php
                                        $selectedTransmissions = old('transmission_ids', $lead->transmissions->pluck('id')->toArray());
                                    @endphp
                                </select>
                                @error('transmission_ids')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Colours</label>
                                <select name="colour_ids[]" id="colour_ids" class="form-select @error('colour_ids') is-invalid @enderror" multiple>
                                    @php
                                        $selectedColours = old('colour_ids', $lead->colours->pluck('id')->toArray());
                                    @endphp
                                </select>
                                @error('colour_ids')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Page 4: Purchase Details -->
                    <div class="wizard-page" id="page4" style="display: none;">
                        <h5 class="mb-3">Purchase Details</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Purchase Type</label>
                                <select name="purchase_type" id="purchase_type" class="form-select @error('purchase_type') is-invalid @enderror">
                                    <option value="">Select Purchase Type</option>
                                    <option value="first_time_buy" {{ old('purchase_type', $lead->purchase_type) == 'first_time_buy' ? 'selected' : '' }}>First Time Buy</option>
                                    <option value="exchange_buy" {{ old('purchase_type', $lead->purchase_type) == 'exchange_buy' ? 'selected' : '' }}>Exchange Buy</option>
                                    <option value="additional_buy" {{ old('purchase_type', $lead->purchase_type) == 'additional_buy' ? 'selected' : '' }}>Additional Buy</option>
                                    <option value="scrappage" {{ old('purchase_type', $lead->purchase_type) == 'scrappage' ? 'selected' : '' }}>Scrappage</option>
                                </select>
                                @error('purchase_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Exchange Vehicle Details (Conditional) -->
                            <div class="col-md-12" id="exchange_fields" style="display: {{ old('purchase_type', $lead->purchase_type) == 'exchange_buy' ? 'block' : 'none' }};">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="mb-3">Exchange Vehicle Details</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Vehicle Model</label>
                                                <input type="text" name="exchange_vehicle_model" class="form-control @error('exchange_vehicle_model') is-invalid @enderror" 
                                                       value="{{ old('exchange_vehicle_model', $lead->exchange_vehicle_model) }}" placeholder="Enter vehicle model">
                                                @error('exchange_vehicle_model')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">Fuel Type</label>
                                                <input type="text" name="exchange_fuel_type" class="form-control @error('exchange_fuel_type') is-invalid @enderror" 
                                                       value="{{ old('exchange_fuel_type', $lead->exchange_fuel_type) }}" placeholder="Enter fuel type">
                                                @error('exchange_fuel_type')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">Transmission</label>
                                                <input type="text" name="exchange_transmission" class="form-control @error('exchange_transmission') is-invalid @enderror" 
                                                       value="{{ old('exchange_transmission', $lead->exchange_transmission) }}" placeholder="Enter transmission">
                                                @error('exchange_transmission')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">Manufacture Year</label>
                                                <input type="number" name="exchange_manufacture_year" class="form-control @error('exchange_manufacture_year') is-invalid @enderror" 
                                                       value="{{ old('exchange_manufacture_year', $lead->exchange_manufacture_year) }}" min="1900" max="{{ date('Y') + 1 }}" placeholder="Enter year">
                                                @error('exchange_manufacture_year')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Likely Purchase</label>
                                <select name="likely_purchase" class="form-select @error('likely_purchase') is-invalid @enderror">
                                    <option value="">Select Timeline</option>
                                    <option value="under_15_days" {{ old('likely_purchase', $lead->likely_purchase) == 'under_15_days' ? 'selected' : '' }}>Under 15 Days</option>
                                    <option value="15_to_45_days" {{ old('likely_purchase', $lead->likely_purchase) == '15_to_45_days' ? 'selected' : '' }}>15 to 45 Days</option>
                                    <option value="above_45_days" {{ old('likely_purchase', $lead->likely_purchase) == 'above_45_days' ? 'selected' : '' }}>Above 45 Days</option>
                                </select>
                                @error('likely_purchase')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Next Follow-up Date</label>
                                <input type="date" name="next_follow_up" class="form-control @error('next_follow_up') is-invalid @enderror" 
                                       value="{{ old('next_follow_up', $lead->next_follow_up ? $lead->next_follow_up->format('Y-m-d') : '') }}">
                                @error('next_follow_up')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Page 5: Assignment -->
                    <div class="wizard-page" id="page5" style="display: none;">
                        <h5 class="mb-3">Assignment</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Company</label>
                                <select name="company_id" id="company_id" class="form-select @error('company_id') is-invalid @enderror">
                                    <option value="">Select Company</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}" {{ old('company_id', $lead->company_id) == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('company_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Location</label>
                                <select name="location_id" id="location_id" class="form-select @error('location_id') is-invalid @enderror">
                                    <option value="">Select Location</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ old('location_id', $lead->location_id) == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}{{ $location->state ? ', ' . $location->state : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('location_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Sales Consultant</label>
                                <select name="assigned_to" id="assigned_to" class="form-select @error('assigned_to') is-invalid @enderror">
                                    <option value="">Select Sales Consultant</option>
                                    @foreach($salesConsultants as $consultant)
                                        <option value="{{ $consultant->id }}" {{ old('assigned_to', $lead->assigned_to) == $consultant->id ? 'selected' : '' }}>
                                            {{ $consultant->name }} ({{ $consultant->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('assigned_to')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status', $lead->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $lead->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Additional Comments</label>
                                <textarea name="additional_comments" class="form-control @error('additional_comments') is-invalid @enderror" 
                                          rows="4" placeholder="Enter any additional comments">{{ old('additional_comments', $lead->additional_comments) }}</textarea>
                                @error('additional_comments')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="row mt-4">
                        <div class="col-12 d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" id="prevBtn" style="display: none;">
                                <i class='bx bx-chevron-left'></i> Previous
                            </button>
                            <div></div>
                            <button type="button" class="btn btn-primary" id="nextBtn">
                                Next <i class='bx bx-chevron-right'></i>
                            </button>
                            <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                                <i class='bx bx-save'></i> Update Lead
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-style')
<style>
.wizard-progress .wizard-step {
    color: #999;
    cursor: default;
}
.wizard-progress .wizard-step.active {
    color: #696cff;
    font-weight: bold;
}
.wizard-progress .wizard-step.completed {
    color: #28a745;
}
</style>
@endsection

@section('page-script')
<script>
// Wait for jQuery to be available (Vite loads asynchronously)
(function checkJQuery() {
    if (typeof jQuery !== 'undefined') {
        // jQuery is ready, now load Select2 if not already loaded
        if (typeof jQuery.fn.select2 === 'undefined') {
            // Load Select2 dynamically
            var script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js';
            script.onload = function() {
                // Select2 loaded, initialize page
                initializePage();
            };
            document.head.appendChild(script);
        } else {
            // Select2 already loaded
            initializePage();
        }
    } else {
        // jQuery not ready yet, wait
        setTimeout(checkJQuery, 50);
    }
})();

function initializePage() {
$(document).ready(function() {
    // Setup CSRF token for all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    let currentPage = 1;
    const totalPages = 5;

    // Initialize wizard
    showPage(currentPage);

    // Load existing multi-select data
    loadExistingMultiSelectData();

    // Initialize Select2 for multi-select fields
    $('#variant_ids').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select variants',
        allowClear: true,
        width: '100%'
    });

    $('#fuel_type_ids').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select fuel types',
        allowClear: true,
        width: '100%'
    });

    $('#transmission_ids').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select transmissions',
        allowClear: true,
        width: '100%'
    });

    $('#colour_ids').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select colours',
        allowClear: true,
        width: '100%'
    });

    // Next button
    $('#nextBtn').click(function() {
        if (validatePage(currentPage)) {
            currentPage++;
            showPage(currentPage);
        }
    });

    // Previous button
    $('#prevBtn').click(function() {
        currentPage--;
        showPage(currentPage);
    });

    // Show specific page
    function showPage(page) {
        $('.wizard-page').hide();
        $('#page' + page).show();
        
        const progress = (page / totalPages) * 100;
        $('#wizardProgressBar').css('width', progress + '%');
        
        $('.wizard-step').removeClass('active completed');
        $('.wizard-step').each(function() {
            const stepNum = parseInt($(this).data('step'));
            if (stepNum < page) {
                $(this).addClass('completed');
            } else if (stepNum === page) {
                $(this).addClass('active');
            }
        });
        
        if (page === 1) {
            $('#prevBtn').hide();
        } else {
            $('#prevBtn').show();
        }
        
        if (page === totalPages) {
            $('#nextBtn').hide();
            $('#submitBtn').show();
        } else {
            $('#nextBtn').show();
            $('#submitBtn').hide();
        }
    }

    function validatePage(page) {
        let isValid = true;
        $('#page' + page + ' input[required], #page' + page + ' select[required]').each(function() {
            if (!$(this).val()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!isValid) {
            alert('Please fill in all required fields before proceeding.');
        }
        
        return isValid;
    }

    // Load existing multi-select data for fuel types, transmissions, and colours
    function loadExistingMultiSelectData() {
        const variantIds = $('#variant_ids').val();
        if (variantIds && variantIds.length > 0) {
            // Load fuel types
            $.post('/leads/ajax/fuel-types', { variant_ids: variantIds }, function(data) {
                const selectedFuelTypes = {!! json_encode(old('fuel_type_ids', $lead->fuelTypes->pluck('id')->toArray())) !!};
                $('#fuel_type_ids').select2('destroy');
                $('#fuel_type_ids').html('');
                data.forEach(function(fuelType) {
                    const selected = selectedFuelTypes.includes(fuelType.id) ? 'selected' : '';
                    $('#fuel_type_ids').append('<option value="' + fuelType.id + '" ' + selected + '>' + fuelType.name + '</option>');
                });
                $('#fuel_type_ids').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Select fuel types',
                    allowClear: true,
                    width: '100%'
                });
            });
            
            // Load transmissions
            $.post('/leads/ajax/transmissions', { variant_ids: variantIds }, function(data) {
                const selectedTransmissions = {!! json_encode(old('transmission_ids', $lead->transmissions->pluck('id')->toArray())) !!};
                $('#transmission_ids').select2('destroy');
                $('#transmission_ids').html('');
                data.forEach(function(transmission) {
                    const selected = selectedTransmissions.includes(transmission.id) ? 'selected' : '';
                    $('#transmission_ids').append('<option value="' + transmission.id + '" ' + selected + '>' + transmission.name + '</option>');
                });
                $('#transmission_ids').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Select transmissions',
                    allowClear: true,
                    width: '100%'
                });
            });
            
            // Load colours
            $.post('/leads/ajax/colours', { variant_ids: variantIds }, function(data) {
                const selectedColours = {!! json_encode(old('colour_ids', $lead->colours->pluck('id')->toArray())) !!};
                $('#colour_ids').select2('destroy');
                $('#colour_ids').html('');
                data.forEach(function(colour) {
                    const selected = selectedColours.includes(colour.id) ? 'selected' : '';
                    $('#colour_ids').append('<option value="' + colour.id + '" ' + selected + '>' + colour.name + '</option>');
                });
                $('#colour_ids').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Select colours',
                    allowClear: true,
                    width: '100%'
                });
            });
        }
    }

    // Cascading Dropdowns - Segment -> Sub Segment
    $('#segment_id').change(function() {
        const segmentId = $(this).val();
        const currentSubSegmentId = $('#sub_segment_id').val();
        const currentVehicleModelId = $('#vehicle_model_id').val();
        const currentVariantIds = $('#variant_ids').val() || [];
        
        $('#sub_segment_id').html('<option value="">Select Sub Segment</option>');
        $('#vehicle_model_id').html('<option value="">Select Model</option>');
        $('#variant_ids').html('');
        $('#fuel_type_ids, #transmission_ids, #colour_ids').html('');
        
        if (segmentId) {
            $.get('/leads/ajax/sub-segments/' + segmentId, function(data) {
                data.forEach(function(subSegment) {
                    $('#sub_segment_id').append('<option value="' + subSegment.id + '">' + subSegment.name + '</option>');
                });
                
                // Try to restore the previous selection if it still exists
                if (currentSubSegmentId && $('#sub_segment_id option[value="' + currentSubSegmentId + '"]').length > 0) {
                    $('#sub_segment_id').val(currentSubSegmentId).trigger('change');
                }
            });
        }
    });

    // Sub Segment -> Model
    $('#sub_segment_id').change(function() {
        const subSegmentId = $(this).val();
        const currentVehicleModelId = $('#vehicle_model_id').val();
        const currentVariantIds = $('#variant_ids').val() || [];
        
        $('#vehicle_model_id').html('<option value="">Select Model</option>');
        $('#variant_ids').html('');
        $('#fuel_type_ids, #transmission_ids, #colour_ids').html('');
        
        if (subSegmentId) {
            $.get('/leads/ajax/vehicle-models/' + subSegmentId, function(data) {
                data.forEach(function(model) {
                    $('#vehicle_model_id').append('<option value="' + model.id + '">' + model.name + '</option>');
                });
                
                // Try to restore the previous selection if it still exists
                if (currentVehicleModelId && $('#vehicle_model_id option[value="' + currentVehicleModelId + '"]').length > 0) {
                    $('#vehicle_model_id').val(currentVehicleModelId).trigger('change');
                }
            });
        }
    });

    // Model -> Variants
    $('#vehicle_model_id').change(function() {
        const modelId = $(this).val();
        const currentVariantIds = $('#variant_ids').val() || [];
        
        $('#variant_ids').html('');
        $('#fuel_type_ids, #transmission_ids, #colour_ids').html('');
        
        if (modelId) {
            $.get('/leads/ajax/variants/' + modelId, function(data) {
                data.forEach(function(variant) {
                    $('#variant_ids').append('<option value="' + variant.id + '">' + variant.name + '</option>');
                });
                
                // Try to restore the previous selections if they still exist
                if (currentVariantIds.length > 0) {
                    const validVariantIds = currentVariantIds.filter(id => 
                        $('#variant_ids option[value="' + id + '"]').length > 0
                    );
                    if (validVariantIds.length > 0) {
                        $('#variant_ids').val(validVariantIds).trigger('change');
                    }
                }
            });
        }
    });

    // Variants -> Fuel Types, Transmissions, Colours
    $('#variant_ids').change(function() {
        const variantIds = $(this).val();
        
        if (variantIds && variantIds.length > 0) {
            $.post('/leads/ajax/fuel-types', { variant_ids: variantIds }, function(data) {
                $('#fuel_type_ids').select2('destroy');
                $('#fuel_type_ids').html('');
                data.forEach(function(fuelType) {
                    $('#fuel_type_ids').append('<option value="' + fuelType.id + '">' + fuelType.name + '</option>');
                });
                $('#fuel_type_ids').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Select fuel types',
                    allowClear: true,
                    width: '100%'
                });
            });
            
            $.post('/leads/ajax/transmissions', { variant_ids: variantIds }, function(data) {
                $('#transmission_ids').select2('destroy');
                $('#transmission_ids').html('');
                data.forEach(function(transmission) {
                    $('#transmission_ids').append('<option value="' + transmission.id + '">' + transmission.name + '</option>');
                });
                $('#transmission_ids').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Select transmissions',
                    allowClear: true,
                    width: '100%'
                });
            });
            
            $.post('/leads/ajax/colours', { variant_ids: variantIds }, function(data) {
                $('#colour_ids').select2('destroy');
                $('#colour_ids').html('');
                data.forEach(function(colour) {
                    $('#colour_ids').append('<option value="' + colour.id + '">' + colour.name + '</option>');
                });
                $('#colour_ids').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Select colours',
                    allowClear: true,
                    width: '100%'
                });
            });
        } else {
            $('#fuel_type_ids, #transmission_ids, #colour_ids').html('');
        }
    });

    // Purchase Type -> Exchange Fields
    $('#purchase_type').change(function() {
        if ($(this).val() === 'exchange_buy') {
            $('#exchange_fields').slideDown();
        } else {
            $('#exchange_fields').slideUp();
        }
    });

    // Company -> Location
    $('#company_id').change(function() {
        const companyId = $(this).val();
        $('#location_id').html('<option value="">Select Location</option>');
        $('#assigned_to').html('<option value="">Select Sales Consultant</option>');
        
        if (companyId) {
            $.get('/leads/ajax/locations/' + companyId, function(data) {
                data.forEach(function(location) {
                    $('#location_id').append('<option value="' + location.id + '">' + location.name + (location.state ? ', ' + location.state : '') + '</option>');
                });
            });
        }
    });

    // Location -> Sales Consultant
    $('#location_id').change(function() {
        const locationId = $(this).val();
        $('#assigned_to').html('<option value="">Select Sales Consultant</option>');
        
        if (locationId) {
            $.get('/leads/ajax/sales-consultants/' + locationId, function(data) {
                data.forEach(function(consultant) {
                    $('#assigned_to').append('<option value="' + consultant.id + '">' + consultant.name + ' (' + consultant.email + ')</option>');
                });
            });
        }
    });
});
} // End initializePage
</script>
@endsection
