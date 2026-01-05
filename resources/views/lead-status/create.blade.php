@extends('layouts/contentNavbarLayout')

@section('title', 'Create Lead Status')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
    Create Lead Status
</h4>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">New Lead Status</h5>
                <a href="{{ url('/lead-status') }}" class="btn btn-secondary">
                    Back to list
                </a>
            </div>
            <div class="card-body">
                <form id="leadStatusForm" onsubmit="handleSubmit(event)">
                    <div class="mb-3">
                        <label class="form-label" for="status_name">Status Name <span class="text-danger">*</span></label>
                        <select class="form-select" id="status_name" name="status_name" required>
                            <option value="">Select Status</option>
                            <option value="active">Active</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>

                    <div class="pt-3">
                        <button type="submit" class="btn btn-primary">
                            Create Lead Status
                        </button>
                        <a href="{{ url('/lead-status') }}" class="btn btn-secondary">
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
    
    const statusName = document.getElementById('status_name').value;
    
    if(statusName === '') {
        alert('Please select a status');
        return;
    }
    
    alert('Lead Status created successfully!\nStatus: ' + statusName);
    window.location.href = '{{ url("/lead-status") }}';
}
</script>
@endsection