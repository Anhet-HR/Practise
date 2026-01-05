@extends('layouts/contentNavbarLayout')

@section('title', 'Lead Status')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
  Lead Status
</h4>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Lead Status List</h5>
        <a href="{{ url('/lead-status/create') }}" class="btn btn-primary">
            Add Lead Status
        </a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Status Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td><span class="badge bg-success">Active</span></td>
                    <td>
                        <a href="{{ url('/lead-status/1') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-status/1/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(1)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td><span class="badge bg-danger">Closed</span></td>
                    <td>
                        <a href="{{ url('/lead-status/2') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-status/2/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(2)">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this lead status?')) {
        alert('Lead status deleted successfully!');
        // Here you would typically make an AJAX call to delete the item
        // For now, we'll just show a success message
    }
}
</script>
@endsection