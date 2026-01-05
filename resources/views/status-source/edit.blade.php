@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Status Source')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
    Edit Status Source
</h4>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Edit Status Source</h5>
                <a href="{{ url('/status-source') }}" class="btn btn-secondary">
                    Back to list
                </a>
            </div>
            <div class="card-body">
                <form id="statusSourceForm" onsubmit="handleSubmit(event)">
                    <input type="hidden" id="status_source_id" value="1">
                    
                    <div class="mb-3">
                        <label class="form-label" for="status_source_name">Status Source <span class="text-danger">*</span></label>
                        <select class="form-select" id="status_source_name" name="status_source_name" required>
                            <option value="">Select Status Source</option>
                            <option value="interested" selected>Interested</option>
                            <option value="positive_response">Positive Response</option>
                            <option value="td_appointment_taken">TD Appointment Taken</option>
                            <option value="td_completed">TD Completed</option>
                            <option value="no_response_no_reply">No Response / No Reply</option>
                            <option value="duplicate_enquiry">Duplicate Enquiry</option>
                            <option value="far_from_reach">Far from Reach</option>
                            <option value="forever_no_response">Forever No Response</option>
                            <option value="just_enquiry">Just Enquiry</option>
                            <option value="lost_to_other_brand">Lost to Other Brand or Competitor</option>
                            <option value="negative_response">Negative Response</option>
                            <option value="booked">Booked</option>
                            <option value="number_not_contactable">Number Not Contactable</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="active" selected>Active</option>
                            <option value="close">Close</option>
                        </select>
                    </div>

                    <div class="pt-3">
                        <button type="submit" class="btn btn-primary">
                            Update Status Source
                        </button>
                        <a href="{{ url('/status-source') }}" class="btn btn-secondary">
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
    
    const statusSourceName = document.getElementById('status_source_name').value;
    const status = document.getElementById('status').value;
    const id = document.getElementById('status_source_id').value;
    
    if(statusSourceName === '' || status === '') {
        alert('Please fill all required fields');
        return;
    }
    
    const sourceText = document.getElementById('status_source_name').options[document.getElementById('status_source_name').selectedIndex].text;
    alert('Status Source updated successfully!\nID: ' + id + '\nStatus Source: ' + sourceText + '\nStatus: ' + status);
    window.location.href = '{{ url("/status-source") }}';
}
</script>
@endsection