@extends('layouts/contentNavbarLayout')

@section('title', 'Makes')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
  Makes
</h4>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Makes List</h5>
        <a href="{{ route('makes.create') }}" class="btn btn-primary">
            Add Make
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Make Name</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $make)
                <tr>
                    <td>{{ $make->id }}</td>
                    <td>{{ $make->name }}</td>
                    <td>
                        <span class="badge bg-{{ $make->status == 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($make->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('makes.edit', $make->id) }}" class="btn btn-sm btn-warning">
                            <i class="bx bx-edit-alt"></i> Edit
                        </a>
                        <button class="btn btn-sm btn-danger" onclick="deleteMake({{ $make->id }})">
                            <i class="bx bx-trash"></i> Delete
                        </button>

                        {{-- Hidden form for delete --}}
                        <form id="delete-form-{{ $make->id }}" method="POST" action="{{ route('makes.destroy', $make->id) }}" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No Makes found.</td>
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
function deleteMake(id) {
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
