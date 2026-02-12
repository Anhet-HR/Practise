@forelse($employees as $employee)
    <tr id="row-{{ $employee->id }}">
        <td>{{ $loop->iteration + ($employees->currentPage() - 1) * $employees->perPage() }}</td>
        <td>{{ $employee->emp_code }}</td>
        <td>{{ $employee->email }}</td>
        <td>{{ $employee->employee_name }}</td>
        <td>{{ $employee->mobile_number }}</td>
        <td>{{ $employee->designation->designation_name ?? '-' }}</td>
        <td>{{ $employee->company->name ?? '-' }}</td>
        <td>{{ $employee->segment->name ?? '-' }}</td>
        <td>
            <span class="badge bg-{{ $employee->employee_status === 'active' ? 'success' : 'secondary' }}">
                {{ ucfirst($employee->employee_status ?? 'active') }}
            </span>
        </td>
        <td>
            @can('employee:edit')
            <a href="{{ route('employee.edit', $employee->id) }}" class="btn btn-sm btn-warning">
                Edit
            </a>
            @endcan
        </td>
    </tr>
@empty
    <tr>
        <td colspan="10" class="text-center text-muted">No employees found</td>
    </tr>
@endforelse
