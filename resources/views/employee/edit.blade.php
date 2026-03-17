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
    <span class="text-muted fw-light">Edit Employee</span>
</h4>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Edit Employee</h5>
        <a href="{{route('employee.index')}}" class="btn btn-secondary">Back to list</a>
    </div>

    <div class="card-body">
        <div class="form-container">
            <form action="{{ route('employee.update',$employee->id) }}" method="POST">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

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
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Designation <span class="text-danger">*</span>
                        </label>
                        <select
                            name="designation_id" id="designation_id"
                            class="form-select @error('designation_id') is-invalid @enderror">
                            <option value="">Select Designation</option>
                            @foreach($designations as $designation)
                                <option value="{{ $designation->id }}"
                                     {{ old('designation_id', $employee->designation_id ?? '') == $designation->id ? 'selected' : '' }}>
                                    {{ $designation->designation_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('designation_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            Is Managed <span class="text-danger">*</span>
                        </label>

                        <div class="form-check form-switch">
                            <!-- OFF value -->
                            <input type="hidden" name="reporting_status" value="0">

                            <!-- ON value -->
                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="reporting_status"
                                name="reporting_status"
                                value="1"
                                style="width:40px;height:20px;cursor:pointer;"
                                {{ old('reporting_status', optional($employee->user)->reporting_status ?? 0) == 1 ? 'checked' : '' }}
                            >
                        </div>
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
                            <input type="password" name="password" id="emp_password" class="form-control @error('password') is-invalid @enderror">
                            <button class="btn btn-outline-secondary" type="button" id="toggleEmpPassword">
                                <i class="bx bx-hide" id="empPasswordIcon"></i>
                            </button>
                        </div>
                        <div class="form-text">Password must be at least 8 characters</div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3 {{ old('is_user', $employee->is_user ?? '') == 'yes' ? '' : 'd-none' }}" id="role">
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
                            value="{{ old('left_date', optional($employee->left_date)->format('Y-m-d')) }}"
                        >
                        @error('left_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">
                            Employee Status <span class="text-danger">*</span>
                        </label>
                        <select
                            name="employee_status" id="employee_status"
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

                @php
                    $reportingStatus = old('reporting_status', optional($employee->user)->reporting_status ?? 0);
                @endphp

                {{-- ORGANIZATION DETAILS --}}
                <div class="form-section-title mt-4 {{ $reportingStatus == 0 ? '' : 'd-none' }}" id="organization_title">Organization Details </div>
                <div class="row g-3  {{ $reportingStatus == 0 ? '' : 'd-none' }}" id="organization">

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
                                    {{ old('company_id',$employee->company_id ?? '') == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('company_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="border rounded-3 mb-3" id="location-box" style="display:none;">
                        <div class="bg-light p-3 rounded-top d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-capitalize" id="company-title">

                            </span>

                            <!-- <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary select-group"
                                data-target="location-group"
                            >
                                Select All
                            </button> -->
                        </div>

                        <div class="row px-3 py-3" id="location-group">
                            {{-- AJAX locations will come here --}}
                        </div>
                    </div>

                    <div class="border rounded-3 mb-3">
                        <div class="bg-light p-3 rounded-top d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-capitalize">
                                Segment <span class="text-danger">*</span>
                            </span>
                        </div>
                        <div class="row px-3 py-3" id="segment-group">
                            @foreach($segments as $segment)
                                <div class="col-md-3 col-sm-6 mb-2">
                                    <div class="form-check">
                                        <input
                                            type="checkbox"
                                            class="form-check-input segment-checkbox"
                                            id="segment_{{ $segment->id }}"
                                            name="segment_id[]"
                                            value="{{ $segment->id }}"
                                            {{ in_array($segment->id, old('segment_id', $employee->segment_id ?? [])) ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label text-muted" for="segment_{{ $segment->id }}">
                                            {{ $segment->name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @error('segment_id')
                            <div class="text-danger small px-3 pb-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="border rounded-3 mb-3" id="subsegment-box" style="display:none;">
                        <div class="bg-light p-3 rounded-top d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-capitalize" id="segment-title">
                                Sub Segment
                            </span>

                            <!-- <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary select-group"
                                data-target="subsegment-group"
                            >
                                Select All
                            </button> -->
                        </div>

                        <div class="row px-3 py-3" id="subsegment-group"></div>
                    </div>

                    <div class="border rounded-3 mb-3">
                        <div class="bg-light p-3 rounded-top d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-capitalize">Department</span>

                            <!-- <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary select-group"
                                data-target="department-group"
                            >
                                Select All
                            </button> -->
                        </div>

                        <div class="row px-3 py-3" id="department-group">
                            @foreach ($departments as $department)
                                <div class="col-md-3 col-sm-6 mb-2">
                                    <div class="form-check">
                                        <input
                                            type="checkbox"
                                            class="form-check-input department-checkbox"
                                            id="department_{{ $department->id }}"
                                            name="department_id[]"
                                            value="{{ $department->id }}"
                                            {{ in_array($department->id, old('department_id',$employee->department_id ?? [])) ? 'checked' : '' }}
                                        >
                                        <label
                                            class="form-check-label text-muted"
                                            for="department_{{ $department->id }}"
                                        >
                                            {{ $department->department_name }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="border rounded-3 mb-3">
                        <div class="bg-light p-3 rounded-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span class="fw-semibold text-capitalize">Reporting To</span>
                            <div class="d-flex align-items-center gap-2" id="reporting-search-wrap" style="display:none !important;">
                                <input type="text"
                                    class="form-control form-control-sm"
                                    id="reporting-search"
                                    placeholder="Search by name, emp code, or email..."
                                    style="min-width: 220px;">
                            </div>
                        </div>

                        <div class="px-3 py-3" id="reporting-placeholder">
                            <p class="text-muted mb-0 small">Select a company above to load and search report-to persons.</p>
                        </div>

                        <div class="row px-3 py-3" id="user-group" style="display:none;">
                            {{-- AJAX: employees by company + search --}}
                        </div>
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

// Wait for jQuery to be available (Vite/asset pipeline may load it asynchronously)
(function checkJQueryForEmployeeEdit() {
    if (typeof jQuery !== 'undefined') {
        initializeEmployeeEditPage();
    } else {
        setTimeout(checkJQueryForEmployeeEdit, 50);
    }
})();

function initializeEmployeeEditPage() {
    $(document).ready(function () {

    // ================================
    // URLs
    // ================================
    const bySegmentUrl = "{{ route('employee.bySegment', ':segmentId') }}";
    const byCompanyUrl = "{{ route('employee.byLocations', ':companyId') }}";
    const employeesByCompanyUrl = "{{ route('employee.employeesByCompany', ['company' => ':companyId']) }}";

    // ================================
    // Old / existing selected values
    // ================================
    const selectedSubsegments = @json(old('subsegment_id', $employee->subsegment_id ?? []));
    const selectedLocations   = @json(old('dealer_location_id', $employee->dealer_location_id ?? []));
    const selectedReportingTo = @json(old('reporting_to', $employee->reporting_to ?? []));
    const excludeEmployeeId   = {{ $employee->id }};

    // ================================
    // Load Subsegments (multi-segment)
    // ================================
    function loadSubsegmentsForSelected() {
        const selectedSegmentIds = $('.segment-checkbox:checked').map(function () {
            return $(this).val();
        }).get();

        if (selectedSegmentIds.length === 0) {
            $('#subsegment-group').html('');
            $('#subsegment-box').hide();
            return;
        }

        // Keep currently checked subsegments so unchecking one segment doesn't lose others
        const currentlyChecked = $('.subsegment-checkbox:checked').map(function () {
            return $(this).val();
        }).get();
        const allChecked = [...new Set([...currentlyChecked, ...selectedSubsegments.map(String)])];

        const promises = selectedSegmentIds.map(function (segmentId) {
            const url = bySegmentUrl.replace(':segmentId', segmentId);
            return $.get(url);
        });

        $.when.apply($, promises).done(function () {
            const results = promises.length === 1
                ? [arguments[0]]
                : Array.from(arguments).map(function (a) { return Array.isArray(a) ? a[0] : a; });

            const seen = {};
            const allSubsegments = [];
            results.forEach(function (data) {
                (Array.isArray(data) ? data : [data]).forEach(function (subsegment) {
                    if (subsegment && subsegment.id && !seen[subsegment.id]) {
                        seen[subsegment.id] = true;
                        allSubsegments.push(subsegment);
                    }
                });
            });

            let html = '';
            allSubsegments.forEach(function (subsegment) {
                const checked = allChecked.includes(subsegment.id.toString()) ? 'checked' : '';
                html += `
                    <div class="col-md-3 col-sm-6 mb-2">
                        <div class="form-check">
                            <input
                                type="checkbox"
                                class="form-check-input subsegment-checkbox"
                                name="subsegment_id[]"
                                value="${subsegment.id}"
                                id="subsegment_${subsegment.id}"
                                ${checked}
                            >
                            <label class="form-check-label text-muted" for="subsegment_${subsegment.id}">
                                ${subsegment.subsegment_name}
                            </label>
                        </div>
                    </div>
                `;
            });

            $('#subsegment-group').html(html);
            if (allSubsegments.length > 0) {
                $('#subsegment-box').show();
            } else {
                $('#subsegment-box').hide();
            }
        });
    }

    // Reload subsegments whenever a segment checkbox changes
    $(document).on('change', '.segment-checkbox', function () {
        loadSubsegmentsForSelected();
    });

    // Load subsegments on edit page (existing segments already checked via Blade)
    const segmentIdsOnLoad = @json(old('segment_id', $employee->segment_id ?? []));
    if (segmentIdsOnLoad.length > 0) {
        loadSubsegmentsForSelected();
    }

    // ================================
    // Load Dealer Locations
    // ================================
    function loadLocations(companyId, companyName) {
        if (!companyId) {
            $('#location-group').html('');
            $('#location-box').hide();
            return;
        }

        $('#company-title').text(companyName);
        const url = byCompanyUrl.replace(':companyId', companyId);

        $.ajax({
            url: url,
            type: 'GET',
            success: function (data) {
                let html = '';

                data.forEach(location => {
                    const checked = selectedLocations.map(String).includes(location.id.toString()) ? 'checked' : '';

                    html += `
                        <div class="col-md-3 col-sm-6 mb-2">
                            <div class="form-check">
                                <input
                                    type="checkbox"
                                    class="form-check-input location-checkbox"
                                    name="dealer_location_id[]"
                                    value="${location.id}"
                                    id="location_${location.id}"
                                    ${checked}
                                >
                                <label class="form-check-label text-muted" for="location_${location.id}">
                                    ${location.name}
                                </label>
                            </div>
                        </div>
                    `;
                });

                $('#location-group').html(html);
                $('#location-box').show();
            }
        });
    }

    // Company change
    $('#company_id').on('change', function () {
        const companyId   = $(this).val();
        const companyName = $('#company_id option:selected').text();
        loadLocations(companyId, companyName);
        loadReportingEmployees(companyId);
    });

    // Load locations on edit page
    const companyIdOnLoad = "{{ old('company_id', $employee->company_id) }}";
    if (companyIdOnLoad) {
        const companyText = "{{ optional($employee->company)->name ?? '' }}";
        loadLocations(companyIdOnLoad, companyText);
        loadReportingEmployees(companyIdOnLoad);
    }

    // ================================
    // Load Reporting To employees by company (with search, exclude current)
    // ================================
    let reportingSearchTimeout;
    function loadReportingEmployees(companyId, search) {
        if (!companyId) {
            $('#reporting-placeholder').show().html('<p class="text-muted mb-0 small">Select a company above to load and search report-to persons.</p>');
            $('#user-group').hide().html('');
            $('#reporting-search-wrap').hide();
            return;
        }

        let url = employeesByCompanyUrl.replace(':companyId', companyId);
        const params = [];
        if (search) params.push('search=' + encodeURIComponent(search));
        params.push('exclude_employee=' + excludeEmployeeId);
        if (params.length) url += '?' + params.join('&');

        $('#reporting-placeholder').show().html('<p class="text-muted mb-0 small"><span class="spinner-border spinner-border-sm" role="status"></span> Loading...</p>');
        $('#user-group').hide();

        $.ajax({
            url: url,
            type: 'GET',
            success: function (data) {
                let html = '';
                if (data.length === 0) {
                    html = '<p class="text-muted mb-0 small col-12">No employees found in this company.</p>';
                } else {
                    data.forEach(function (manager) {
                        const checked = selectedReportingTo.map(String).includes(manager.id.toString()) ? 'checked' : '';
                        html += `
                            <div class="col-md-3 col-sm-6 mb-2 reporting-employee-row" data-name="${(manager.employee_name || '').toLowerCase()}" data-email="${(manager.email || '').toLowerCase()}" data-empcode="${(manager.emp_code || '').toLowerCase()}">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input user-checkbox" id="user_${manager.id}" name="reporting_to[]" value="${manager.id}" ${checked}>
                                    <label class="form-check-label text-muted" for="user_${manager.id}">
                                        ${manager.employee_name}
                                        <small class="text-secondary">(${manager.designation ? (manager.designation.designation_name || '') : ''})</small>
                                    </label>
                                </div>
                            </div>
                        `;
                    });
                }
                $('#user-group').html(html).show();
                $('#reporting-placeholder').hide();
                $('#reporting-search-wrap').show();
                filterReportingBySearch();
            }
        });
    }

    function filterReportingBySearch() {
        const term = ($('#reporting-search').val() || '').toLowerCase().trim();
        $('#user-group .reporting-employee-row').each(function () {
            const $row = $(this);
            const match = !term || $row.data('name').indexOf(term) >= 0 || $row.data('email').indexOf(term) >= 0 || $row.data('empcode').indexOf(term) >= 0;
            $row.toggle(match);
        });
    }

    $('#reporting-search').on('input', function () {
        clearTimeout(reportingSearchTimeout);
        reportingSearchTimeout = setTimeout(filterReportingBySearch, 150);
    });

    $('#reporting_status').on('change', function () {

        if ($(this).is(':checked')) {
            // checked → keep hidden
            $('#organization').addClass('d-none');
            $('#organization_title').addClass('d-none');
        } else {
            // unchecked → show
            $('#organization').removeClass('d-none');
            $('#organization_title').removeClass('d-none');
        }

    });

});
}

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
