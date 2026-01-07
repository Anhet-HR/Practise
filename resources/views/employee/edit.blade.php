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
    .form-label-required::after {
        content: " *";
        color: #dc3545;
    }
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
        <a href="#" class="btn btn-secondary">Back to list</a>
    </div>

    <div class="card-body">
        <div class="form-container">
            <form>

                {{-- BASIC DETAILS --}}
                <div class="form-section-title">Basic Details</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label form-label-required">Emp Code</label>
                        <input type="text" class="form-control" value="EMP001">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-required">MILE ID</label>
                        <input type="text" class="form-control" value="MILE1023">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-required">Employee Name</label>
                        <input type="text" class="form-control" value="Suresh Kumar">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-required">Designation</label>
                        <select class="form-select">
                            <option>Manager</option>
                            <option>Sales Person</option>
                            <option>Telecaller</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-required">Date of Joining</label>
                        <input type="date" class="form-control">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-required">Mobile Number</label>
                        <input type="text" class="form-control" value="9876543210">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Email ID</label>
                        <input type="email" class="form-control" value="suresh@mail.com">
                    </div>
                </div>

                {{-- ORGANIZATION DETAILS --}}
                <div class="form-section-title mt-4">Organization Details</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label form-label-required">Branch</label>
                        <select class="form-select">
                            <option>Chennai</option>
                            <option>Madurai</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-required">Department</label>
                        <select class="form-select">
                            <option>Sales</option>
                            <option>HR</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-required">Segment</label>
                        <select class="form-select">
                            <option>Retail</option>
                            <option>Corporate</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-required">Sub Segment</label>
                        <select class="form-select">
                            <option>Walk-in</option>
                            <option>B2B</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-required">Reporting To</label>
                        <select class="form-select">
                            <option>CEO - Ravi</option>
                            <option>Manager - Arun</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label form-label-required">Employee Status</label>
                        <select class="form-select">
                            <option>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>
                </div>

                {{-- LEFT DETAILS --}}
                <div class="form-section-title mt-4">Employment Status</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Is Left</label>
                        <select class="form-select" id="is_left">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>

                    <div class="col-md-4 d-none" id="left_date_div">
                        <label class="form-label form-label-required">Left Date</label>
                        <input type="date" class="form-control">
                    </div>
                </div>

                {{-- USER DETAILS --}}
                <div class="form-section-title mt-4">User Account</div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label form-label-required">Is User</label>
                        <select class="form-select" id="is_user">
                            <option value="no">No</option>
                            <option value="yes">Yes</option>
                        </select>
                    </div>

                    <div class="col-md-4 d-none" id="username_div">
                        <label class="form-label form-label-required">Username</label>
                        <input type="text" class="form-control" value="suresh.user">
                    </div>

                    <div class="col-md-4 d-none" id="password_div">
                        <label class="form-label form-label-required">Password</label>
                        <div class="input-group">
                            <input type="password" id="emp_password" class="form-control" value="password123">
                            <button class="btn btn-outline-secondary" type="button" id="toggleEmpPassword">
                                <i class="bx bx-hide" id="empPasswordIcon"></i>
                            </button>
                        </div>
                        <div class="form-text">Password must be at least 8 characters</div>
                    </div>

                </div>

                {{-- ACTIONS --}}
                <div class="mt-4 text-end">
                    <button class="btn btn-primary">Save Employee</button>
                    <button class="btn btn-outline-secondary">Cancel</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>

    document.getElementById('is_user').addEventListener('change', function () {
        document.getElementById('username_div').classList.toggle('d-none', this.value !== 'yes');
        document.getElementById('password_div').classList.toggle('d-none', this.value !== 'yes');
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
