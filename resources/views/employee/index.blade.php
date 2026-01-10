@extends('layouts/contentNavbarLayout')

@section('title', 'Employees')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
  Employees
</h4>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Employee List</h5>
        <a href="{{route('employee.create')}}" class="btn btn-primary">
            Add Employee
        </a>
    </div>

    <div class="table-responsive">
        <table class="table ">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Emp Code</th>
                    <th>Email</th>
                    <th>Name</th>
                    <th>Mobile Number</th>
                    <th>Designation</th>
                    <th>Company</th>
                    <th>Segment</th>
                    <th width="150">Actions</th>
                </tr>
            </thead>
            <tbody>
                
                @forelse($employees as $employee)
                    <tr id="row-{{ $employee->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $employee->emp_code }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->name }}</td>
                        <td>{{ $employee->mobile_number }}</td>
                        <td>{{ $employee->designation->designation_name ?? '-' }}</td>
                        <td>{{ $employee->company->name ?? '-'}}</td>
                        <td>{{ $employee->segment->name ?? '-'}}</td>
                        <td>
                            <a href="{{ route('employee.edit', $employee->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            No employees found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('page-script')
<script>

</script>
@endsection
