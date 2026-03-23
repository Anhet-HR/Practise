@php
  $nodeId = (int) $employeeId;
  $visited = $visited ?? [];
  if (isset($visited[$nodeId]) || !isset($employeesById[$nodeId])) {
      return;
  }
  $visited[$nodeId] = true;
  $employee = $employeesById[$nodeId];
  $children = $childrenByManager[$nodeId] ?? [];
@endphp

<li>
  <div class="hierarchy-node">
    <div class="fw-semibold">{{ $employee->employee_name }}</div>
    <div class="small text-muted">
      {{ $employee->emp_code }} | {{ $employee->designation->designation_name ?? 'N/A' }}
    </div>
    <div class="small text-muted">{{ $employee->company->name ?? 'No Company' }}</div>
  </div>

  @if(!empty($children))
    <ul>
      @foreach($children as $childId)
        @include('employee.partials.hierarchy-node', [
          'employeeId' => $childId,
          'employeesById' => $employeesById,
          'childrenByManager' => $childrenByManager,
          'visited' => $visited,
        ])
      @endforeach
    </ul>
  @endif
</li>

