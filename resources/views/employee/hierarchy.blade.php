@extends('layouts/contentNavbarLayout')

@section('title', 'Employee Hierarchy')

@section('page-style')
<style>
  .hierarchy-tree ul {
    list-style: none;
    margin: 0;
    padding-left: 1.25rem;
    border-left: 1px dashed #d9dee3;
  }
  .hierarchy-tree li {
    margin: 0.5rem 0;
    position: relative;
  }
  .hierarchy-tree li::before {
    content: '';
    position: absolute;
    top: 1rem;
    left: -1.25rem;
    width: 1.25rem;
    border-top: 1px dashed #d9dee3;
  }
  .hierarchy-node {
    border: 1px solid #e7e7ff;
    background: #f7f7ff;
    border-radius: 0.5rem;
    padding: 0.6rem 0.75rem;
    display: inline-block;
    min-width: 230px;
  }
</style>
@endsection

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">Employee Hierarchy</h4>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Hierarchy Tree</h5>
    <a href="{{ route('employee.index') }}" class="btn btn-outline-secondary btn-sm">Back to Employees</a>
  </div>
  <div class="card-body hierarchy-tree">
    @if(empty($rootIds))
      <p class="text-muted mb-0">No hierarchy data available.</p>
    @else
      <ul class="ps-0" style="border-left: none;">
        @foreach($rootIds as $rootId)
          @include('employee.partials.hierarchy-node', [
            'employeeId' => $rootId,
            'employeesById' => $employeesById,
            'childrenByManager' => $childrenByManager,
            'visited' => [],
          ])
        @endforeach
      </ul>
    @endif
  </div>
</div>
@endsection

