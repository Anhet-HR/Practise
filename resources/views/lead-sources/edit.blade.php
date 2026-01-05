@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Lead Source')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
    Edit Lead Source
</h4>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Edit Lead Source</h5>
                <a href="{{ url('/lead-sources') }}" class="btn btn-secondary">
                    Back to list
                </a>
            </div>
            <div class="card-body">
                <form id="leadSourceForm" onsubmit="handleSubmit(event)">
                    <input type="hidden" id="lead_source_id" value="1">
                    
                    <div class="mb-3">
                        <label class="form-label" for="campaign">Campaign <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="campaign" name="campaign" required 
                               value="Outbound Calls" placeholder="Enter campaign name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="enquiry_type">Enquiry Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="enquiry_type" name="enquiry_type" required>
                            <option value="">Select Enquiry Type</option>
                            <option value="tele_in" selected>Tele-In</option>
                            <option value="digital">Digital</option>
                            <option value="walk_in">Walk-In</option>
                            <option value="field">Field</option>
                        </select>
                    </div>

                    <div class="pt-3">
                        <button type="submit" class="btn btn-primary">
                            Update Lead Source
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
    const id = document.getElementById('lead_source_id').value;
    
    if(campaign.trim() === '' || enquiryType === '') {
        alert('Please fill all required fields');
        return;
    }
    
    alert('Lead Source updated successfully!\nID: ' + id + '\nCampaign: ' + campaign + '\nEnquiry Type: ' + enquiryType);
    window.location.href = '{{ url("/lead-sources") }}';
}
</script>
@endsection