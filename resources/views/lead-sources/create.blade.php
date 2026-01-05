@extends('layouts/contentNavbarLayout')

@section('title', 'Create Lead Source')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
    Create Lead Source
</h4>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">New Lead Source</h5>
                <a href="{{ url('/lead-sources') }}" class="btn btn-secondary">
                    Back to list
                </a>
            </div>
            <div class="card-body">
                <form id="leadSourceForm" onsubmit="handleSubmit(event)">
                    <div class="mb-3">
                        <label class="form-label" for="campaign">Campaign <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="campaign" name="campaign" required 
                               placeholder="Enter campaign name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="enquiry_type">Enquiry Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="enquiry_type" name="enquiry_type" required>
                            <option value="">Select Enquiry Type</option>
                            <option value="tele_in">Tele-In</option>
                            <option value="digital">Digital</option>
                            <option value="walk_in">Walk-In</option>
                            <option value="field">Field</option>
                        </select>
                    </div>

                    <div class="pt-3">
                        <button type="submit" class="btn btn-primary">
                            Create Lead Source
                        </button>
                        <a href="{{ url('/lead-sources') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
function handleSubmit(event) {
    event.preventDefault();
    
    const campaign = document.getElementById('campaign').value;
    const enquiryType = document.getElementById('enquiry_type').value;
    
    if(campaign.trim() === '' || enquiryType === '') {
        alert('Please fill all required fields');
        return;
    }
    
    alert('Lead Source created successfully!\nCampaign: ' + campaign + '\nEnquiry Type: ' + enquiryType);
    window.location.href = '{{ url("/lead-sources") }}';
}
</script>
@endsection