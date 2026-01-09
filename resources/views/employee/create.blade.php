@extends('layouts/contentNavbarLayout')

@section('title', 'Create Employee')

@section('page-style')
<style>
    .form-container {
        background: #f8f9fa;
        border-radius: 0.5rem;
        padding: 2rem;
        border: 1px solid #e3e6f0;
        margin-bottom: 1.5rem;
    }
    /* .form-label-required::after {
        content: " *";
        color: #dc3545;
    } */
    .form-section-title {
        color: #495057;
        font-weight: 600;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e9ecef;
    }

    
</style>
@endsection

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
    <span class="text-muted fw-light">Create Employee</span>
</h4>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">New Employee</h5>
        <a href="{{route('employee.index')}}" class="btn btn-secondary">Back to list</a>
    </div>

    <div class="card-body">
        <div class="form-container">
            <form action="{{route('employee.store')}}" method="POST">
                @csrf

                {{-- BASIC DETAILS --}}
                <div class="form-section-title">Basic Details</div>
                <div class="row g-3">
                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-required">
                            Emp Code <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="emp_code"
                            class="form-control @error('emp_code') is-invalid @enderror"
                            value="{{ old('emp_code') }}"
                            placeholder="Enter Emp Code"
                            
                        >
                        @error('emp_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-required">
                            MILE ID <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="mile_id"
                            class="form-control @error('mile_id') is-invalid @enderror"
                            value="{{ old('mile_id') }}"
                            placeholder="Enter MILE ID"
                            
                        >
                        @error('mile_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-required">
                            Employee Name <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="employee_name"
                            class="form-control @error('employee_name') is-invalid @enderror"
                            value="{{ old('employee_name') }}"
                            placeholder="Enter Employee Name"
                            
                        >
                        @error('employee_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-required">Date of Joining <span class="text-danger">*</span></label>
                        <input
                            type="date"
                            name="date_of_joining"
                            class="form-control @error('date_of_joining') is-invalid @enderror"
                            value="{{ old('date_of_joining',date('Y-m-d')) }}"
                           
                        >
                        @error('date_of_joining')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-required">
                            Mobile Number <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="mobile_number"
                            class="form-control @error('mobile_number') is-invalid @enderror"
                            value="{{ old('mobile_number') }}"
                            placeholder="Enter Mobile Number"
                            
                        >
                        @error('mobile_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-required">
                            Email ID <span class="text-danger">*</span>
                        </label>
                        <input
                            type="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="Enter Email"
                            
                        >
                        @error('mobile_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Designation <span class="text-danger">*</span>
                        </label>
                        <select
                            name="designation_id" id="designation_id"
                            class="form-select @error('designation_id') is-invalid @enderror"
                            
                        >
                            <option value="">Select Designation</option>
                            @foreach($designations as $designation)
                                <option value="{{ $designation->id }}"
                                    {{ old('designation_id') == 'active' ? 'selected' : '' }}>
                                    {{ $designation->designation_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('designation_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Company <span class="text-danger">*</span>
                        </label>
                        <select
                            name="company_id" id="company_id"
                            class="form-select @error('company_id') is-invalid @enderror">
                            <option value="">Select Company</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ old('company_id') == 'active' ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('company_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- ORGANIZATION DETAILS --}}
                <div class="form-section-title mt-4">Organization Details </div>
                <div class="row g-3">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Dealer Location <span class="text-danger">*</span>
                        </label>

                        <select
                            name="dealer_location_id[]" id="dealer_location_id"
                            class="form-select js-example-basic-single js-states @error('dealer_location_id') is-invalid @enderror"
                            multiple
                        >
                            
                        </select>

                        @error('dealer_location_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Department <span class="text-danger">*</span>
                        </label>
                        <select
                            name="department_id[]" id="department_id"
                            class="form-select @error('department_id') is-invalid @enderror" multiple>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}"
                                    {{ in_array($department->id, old('department_id', [])) ? 'selected' : '' }}>
                                    {{ $department->department_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Segment <span class="text-danger">*</span>
                        </label>
                        <select
                            name="segment_id"
                            id="segment_id"
                            class="form-select @error('segment_id') is-invalid @enderror"
                            
                        >
                            <option value="">Select Segment</option>
                            @foreach($segments as $segment)
                                <option value="{{ $segment->id }}"
                                    {{ old('segment_id', )}}>
                                    {{ $segment->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('segment_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-required">
                            Sub Segment <span class="text-danger">*</span>
                        </label>

                        <select
                            name="subsegment_id[]"
                            id="subsegment_id"
                            class="form-select @error('subsegment_id') is-invalid @enderror"
                            multiple
                        >
                            {{-- options loaded via ajax --}}
                        </select>

                        @error('subsegment_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-required">
                            Reporting To  <span class="text-danger">*</span> <input type="hidden" name="reporting_status" value="0">
                            <input
                                class="form-check-input"
                                name="reporting_status"
                                type="checkbox"
                                value="1"
                                id="reporting_status"
                                checked
                            >
                        </label>

                        <select
                            name="reporting_to[]"
                            id="reporting_to"
                            class="form-select select2 @error('reporting_to') is-invalid @enderror"
                            multiple
                        >
                        
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ in_array($user->id, old('reporting_to', [])) ? 'selected' : '' }}>
                                    {{ $user->name }}  {{ $user->designation->designation_name ?? '' }}
                                </option>
                            @endforeach
                        </select>

                        @error('reporting_to')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>



                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Employee Status <span class="text-danger">*</span>
                        </label>
                        <select
                            name="employee_status" id="employee_status"
                            class="form-select @error('employee_status') is-invalid @enderror">
                            <option value="active" {{ old('employee_status') == 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive" {{ old('employee_status') == 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                        @error('employee_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- LEFT DETAILS --}}
                <!-- <div class="form-section-title mt-4">Employment Status <span class="text-danger">*</span></div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Is Left <span class="text-danger">*</span></label>
                        <select class="form-select" name="is_left" id="is_left">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3 d-none" id="left_date_div">
                        <label class="form-label form-label-required">Left Date <span class="text-danger">*</span></label>
                        <input
                            type="date"
                            name="left_date"
                            class="form-control @error('left_date') is-invalid @enderror"
                            value="{{ old('left_date',date('Y-m-d')) }}"
                            
                        >
                        @error('left_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div> -->

                {{-- USER DETAILS --}}
                <div class="form-section-title mt-4">User Account</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label form-label-required">Is User <span class="text-danger">*</span></label>
                        <select class="form-select" name="is_user" id="is_user">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>

                    <div class="col-md-4 d-none" id="password_div">
                        <label class="form-label form-label-required">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="emp_password" class="form-control">
                            <button class="btn btn-outline-secondary" type="button" id="toggleEmpPassword">
                                <i class="bx bx-hide" id="empPasswordIcon"></i>
                            </button>
                        </div>
                        <div class="form-text">Password must be at least 8 characters</div>
                    </div>

                    <div class="col-md-4 mb-3 d-none" id="role">
                        <label class="form-label form-label-required">
                            Role <span class="text-danger">*</span>
                        </label>
                        <select
                            name="role_id" id="role_id"
                            class="form-select @error('role_id') is-invalid @enderror"
                            
                        >
                            <option value="">Select Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ old('role_id') }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('role_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                </div>

                {{-- ACTIONS --}}
                <div class="mt-4 text-end">
                    <button class="btn btn-primary">Save Employee</button>
                    <a href="{{route('employee.index')}}" class="btn btn-outline-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>

    // jQuery(document).ready(function($) {
    //     $('#segment_id').select2();
    //     $('#dealer_location_id').select2();
    //     $('#department_id').select2();
    //     $('#subsegment_id').select2();
    //     $('#reporting_to').select2();
    //     $('#company_id').select2();
    //     $('#designation_id').select2();
    //     $('#is_user').select2();
    //     $('#employee_status').select2(); 
    //     $('#role_id').select2();
    // });

    $(document).ready(function () {

        let bySegmentUrl = "{{ route('employee.bySegment', ':segmentId') }}";

        let selectedSubsegments = @json(old('subsegment_id', []));

        function loadSubsegments(segmentId, selectedSubsegments = []) {

            if (!segmentId) {
                $('#subsegment_id').html('');
                return;
            }

            let url = bySegmentUrl.replace(':segmentId', segmentId);

            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {

                    let options = '';

                    $.each(data, function (key, subsegment) {

                        let selected = selectedSubsegments.includes(subsegment.id.toString())
                            ? 'selected'
                            : '';

                        options += `
                            <option value="${subsegment.id}" ${selected}>
                                ${subsegment.subsegment_name}
                            </option>
                        `;
                    });

                    $('#subsegment_id').html(options);
                }
            });
        }

        // On segment change
        $('#segment_id').on('change', function () {
            let segmentId = $(this).val();
            loadSubsegments(segmentId, []);
        });

        let byCompanyUrl = "{{ route('employee.byLocations', ':companyId') }}";

        let selectedLocations = @json(old('dealer_location_id', []));

        function loadLocations(companyId, selectedLocations = []) {

            if (!companyId) {
                $('#dealer_location_id').html('');
                return;
            }

            let url = byCompanyUrl.replace(':companyId', companyId);

            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {

                    let options = '';

                    $.each(data, function (key, location) {

                        let selected = selectedLocations.includes(location.id.toString())
                            ? 'selected'
                            : '';

                        options += `
                            <option value="${location.id}" ${selected}>
                                ${location.name}
                            </option>
                        `;
                    });

                    $('#dealer_location_id').html(options);
                }
            });
        }

        // On company change
        $('#company_id').on('change', function () {
            let companyId = $(this).val();
            loadLocations(companyId, []);
        });
        
    });

    document.getElementById('is_user').addEventListener('change', function () {
        document.getElementById('password_div').classList.toggle('d-none', this.value !== 'yes');
        document.getElementById('role').classList.toggle('d-none', this.value !== 'yes');
    });


    // document.getElementById('is_left').addEventListener('change', function () {
    //     document.getElementById('left_date_div').classList.toggle('d-none', this.value !== 'yes');
    // });


    const toggleEmpPassword = document.getElementById('toggleEmpPassword');
    const empPasswordInput = document.getElementById('emp_password');
    const empPasswordIcon = document.getElementById('empPasswordIcon');

    if (toggleEmpPassword) {
        toggleEmpPassword.addEventListener('click', function () {
            const isPassword = empPasswordInput.type === 'password';
            empPasswordInput.type = isPassword ? 'text' : 'password';
            empPasswordIcon.className = isPassword ? 'bx bx-show' : 'bx bx-hide';
        });
    }

</script>



       

   

@endsection
