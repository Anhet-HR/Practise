@extends('layouts/contentNavbarLayout')

@section('title', 'Lead Types')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
  Lead Types
</h4>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Lead Types List</h5>
        <a href="{{ url('/lead-type-simple/create') }}" class="btn btn-primary">
            Add Lead Type
        </a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Lead Type Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Hot</td>
                    <td>
                        <a href="{{ url('/lead-type-simple/1') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-type-simple/1/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(1)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Warm</td>
                    <td>
                        <a href="{{ url('/lead-type-simple/2') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-type-simple/2/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(2)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Cold</td>
                    <td>
                        <a href="{{ url('/lead-type-simple/3') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-type-simple/3/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(3)">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('page-script')
<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this lead type?')) {
        alert('Lead type deleted successfully! (Static demo)');
    }
}
</script>
@endsection