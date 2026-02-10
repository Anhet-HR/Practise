@extends('layouts/contentNavbarLayout')

@section('title', 'Brand Models')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
  Brand Models
</h4>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Brand Models List</h5>
        <a href="{{ route('brand-models.create') }}" class="btn btn-primary">
            Add Brand Model
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Make</th>
                    <th>Model Name</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $brandModel)
                <tr>
                    <td>{{ $brandModel->id }}</td>
                    <td>{{ $brandModel->make->name }}</td>
                    <td>{{ $brandModel->name }}</td>
                    <td>
                        <span class="badge bg-{{ $brandModel->status == 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($brandModel->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('brand-models.edit', $brandModel->id) }}" class="btn btn-sm btn-warning">
                            <i class="bx bx-edit-alt"></i> Edit
                        </a>
                        <button class="btn btn-sm btn-danger" onclick="deleteBrandModel({{ $brandModel->id }})">
                            <i class="bx bx-trash"></i> Delete
                        </button>

                        {{-- Hidden form for delete --}}
                        <form id="delete-form-{{ $brandModel->id }}" method="POST" action="{{ route('brand-models.destroy', $brandModel->id) }}" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No Brand Models found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('page-script')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function deleteBrandModel(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>
@endsection
