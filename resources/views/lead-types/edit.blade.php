@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Lead Type')

@section('page-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/formvalidation/formValidation.min.css') }}">
@endsection

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
    Edit Lead Type
</h4>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="mb-0">Edit Lead Type</h5>
                <a href="{{ url('/lead-types') }}" class="btn btn-secondary">
                    Back to list
                </a>
            </div>
            <div class="card-body">
                <form id="leadTypeForm" onsubmit="handleSubmit(event)">
                    <input type="hidden" id="lead_type_id" value="1">
                    
                    <div class="mb-3">
                        <label class="form-label" for="name">Lead Type Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required 
                               value="Walk-in" placeholder="Enter lead type name">
                    </div>

                    <div class="pt-3">
                        <button type="submit" class="btn btn-primary">
                            Update Lead Type
                        </button>
                        <a href="{{ url('/lead-types') }}" class="btn btn-secondary">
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
    
    const name = document.getElementById('name').value;
    const id = document.getElementById('lead_type_id').value;
    
    if(name.trim() === '') {
        alert('Please enter a lead type name');
        return;
    }
    
    alert('Lead Type updated successfully!\nID: ' + id + '\nName: ' + name);
    window.location.href = '{{ url("/lead-types") }}';
}
</script>
@endsection