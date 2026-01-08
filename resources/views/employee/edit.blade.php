@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Employee')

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
            <form action="{{ route('employee.update',$employee->id) }}" method="POST">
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
                            value="{{ old('emp_code', $employee->emp_code) }}"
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
                            value="{{ old('mile_id', $employee->mile_id) }}"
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
                            value="{{ old('employee_name', $employee->employee_name) }}"
                            placeholder="Enter Employee Name"
                        >
                        @error('employee_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Designation <span class="text-danger">*</span>
                        </label>
                        <select
                            name="designation_id"
                            class="form-select @error('designation_id') is-invalid @enderror">
                            <option value="">Select Designation</option>
                            @foreach($designations as $designation)
                                <option value="{{ $designation->id }}"
                                     {{ old('designation', $employee->designation_id ?? '') == $designation->id ? 'selected' : '' }}>
                                    {{ $designation->designation_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('designation_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label form-label-required">
                            Date of Joining <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="date_of_joining"
                            class="form-control @error('date_of_joining') is-invalid @enderror"
                            value="{{ old('date_of_joining', optional($employee->date_of_joining)->format('Y-m-d')) }}">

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
                            value="{{ old('mobile_number',$employee->mobile_number) }}"
                            placeholder="Enter Mobile Number">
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
                            value="{{ old('email',$employee->email) }}"
                            placeholder="Enter Email">
                        @error('mobile_number')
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
                            name="dealer_location_id[]"
                            class="form-select @error('dealer_location_id') is-invalid @enderror"
                            multiple
                        >
                            @foreach($dealer_locations as $location)
                                <option value="{{ $location->id }}"
                                    {{ in_array(
                                        $location->id,
                                        old('dealer_location_id', $employee->dealer_location_id ?? [])
                                    ) == $location->id ? 'selected' : '' }}
                                >
                                    {{ $location->name }}
                                </option>
                            @endforeach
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
                            name="department_id"
                            class="form-select @error('department_id') is-invalid @enderror">
                            <option value="">Select Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}"
                                {{ old('department_id', $employee->department_id ?? '') == $department->id ? 'selected' : '' }}>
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
                                    {{ old('segment_id', $employee->segment_id ?? '') == $segment->id ? 'selected' : '' }}>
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
                        <label class="form-label">
                            Reporting To <span class="text-danger">*</span>
                        </label>

                        <select
                            name="reporting_to[]"
                            class="form-select @error('reporting_to') is-invalid @enderror"
                            multiple
                        >
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ in_array(
                                        $user->id,
                                        old('reporting_to', $employee->reporting_to ?? [])
                                    ) == $user->id ? 'selected' : '' }}
                                >
                                    {{ $user->name }} 
                                </option>
                            @endforeach
                        </select>

                        @error('reporting_to')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Employee Status <span class="text-danger">*</span>
                        </label>
                        <select
                            name="employee_status"
                            class="form-select @error('employee_status') is-invalid @enderror"
                            
                        >
                            <option value="">Select Status</option>
                            <option value="active" {{ old('employee_status', $employee->employee_status ?? '') == 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive" {{ old('employee_status', $employee->employee_status ?? '') == 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                        @error('employee_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- LEFT DETAILS --}}
                <div class="form-section-title mt-4">Employment Status <span class="text-danger">*</span></div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Is Left <span class="text-danger">*</span></label>
                        <select class="form-select" name="is_left" id="is_left" >
                            <option value="no" {{ old('is_left', $employee->is_left ?? '') == 'no' ? 'selected' : '' }}>No</option>
                            <option value="yes" {{ old('is_left', $employee->is_left ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3 {{ old('is_left', $employee->is_left ?? '') == 'yes' ? '' : 'd-none' }}" id="left_date_div">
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

                </div>

                {{-- USER DETAILS --}}
                <div class="form-section-title mt-4">User Account</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label form-label-required">Is User <span class="text-danger">*</span></label>
                        <select class="form-select" name="is_user" id="is_user">
                            <option value="no" {{ old('is_user', $employee->is_user ?? '') == 'no' ? 'selected' : '' }}>No</option>
                            <option value="yes" {{ old('is_user', $employee->is_user ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                        </select>
                    </div>

                    <div class="col-md-4 {{ old('is_user', $employee->is_user ?? '') == 'yes' ? '' : 'd-none' }}" id="password_div">
                        <label class="form-label form-label-required">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="emp_password" class="form-control">
                            <button class="btn btn-outline-secondary" type="button" id="toggleEmpPassword">
                                <i class="bx bx-hide" id="empPasswordIcon"></i>
                            </button>
                        </div>
                        <div class="form-text">Password must be at least 8 characters</div>
                    </div>

                    <div class="col-md-4 mb-3 {{ old('is_user', $employee->is_user ?? '') == 'yes' ? '' : 'd-none' }}" id="role">
                        <label class="form-label form-label-required">
                            Role <span class="text-danger">*</span>
                        </label>
                        <select
                            name="role_id"
                            class="form-select @error('role_id') is-invalid @enderror"
                        >
                            <option value="">Select Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ old('role_id', $employee->role_id ?? '') == $role->id ? 'selected' : '' }}>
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

    $(document).ready(function () {

        let bySegmentUrl = "{{ route('employee.bySegment', ':segmentId') }}";

        let selectedSubsegments = @json(old('subsegment_id', $employee->subsegment_id ?? []) );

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

        // Edit page / validation reload
        let initialSegment = $('#segment_id').val();
        if (initialSegment) {
            loadSubsegments(initialSegment, selectedSubsegments);
        }

        // On segment change
        $('#segment_id').on('change', function () {
            let segmentId = $(this).val();
            loadSubsegments(segmentId, []);
        });

    });

     document.getElementById('is_user').addEventListener('change', function () {
         document.getElementById('password_div').classList.toggle('d-none', this.value !== 'yes');
         document.getElementById('role').classList.toggle('d-none', this.value !== 'yes');
     });


    document.getElementById('is_left').addEventListener('change', function () {
        document.getElementById('left_date_div').classList.toggle('d-none', this.value !== 'yes');
    });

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
