@extends('layouts/contentNavbarLayout')

@section('title', 'Status Source')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
  Status Source
</h4>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Status Source List</h5>
        <a href="{{ url('/status-source/create') }}" class="btn btn-primary">
            Add Status Source
        </a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Status Source</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Interested</td>
                    <td><span class="badge bg-success">Active</span></td>
                    <td>
                        <a href="{{ url('/status-source/1') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/1/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(1)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Positive Response</td>
                    <td><span class="badge bg-success">Active</span></td>
                    <td>
                        <a href="{{ url('/status-source/2') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/2/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(2)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>TD Appointment Taken</td>
                    <td><span class="badge bg-success">Active</span></td>
                    <td>
                        <a href="{{ url('/status-source/3') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/3/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(3)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>TD Completed</td>
                    <td><span class="badge bg-success">Active</span></td>
                    <td>
                        <a href="{{ url('/status-source/4') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/4/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(4)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>No Response / No Reply</td>
                    <td><span class="badge bg-danger">Close</span></td>
                    <td>
                        <a href="{{ url('/status-source/5') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/5/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(5)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>Duplicate Enquiry</td>
                    <td><span class="badge bg-danger">Close</span></td>
                    <td>
                        <a href="{{ url('/status-source/6') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/6/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(6)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>Far from Reach</td>
                    <td><span class="badge bg-danger">Close</span></td>
                    <td>
                        <a href="{{ url('/status-source/7') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/7/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(7)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>Forever No Response</td>
                    <td><span class="badge bg-danger">Close</span></td>
                    <td>
                        <a href="{{ url('/status-source/8') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/8/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(8)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>Just Enquiry</td>
                    <td><span class="badge bg-success">Active</span></td>
                    <td>
                        <a href="{{ url('/status-source/9') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/9/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(9)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>Lost to Other Brand or Competitor</td>
                    <td><span class="badge bg-danger">Close</span></td>
                    <td>
                        <a href="{{ url('/status-source/10') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/10/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(10)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>11</td>
                    <td>Negative Response</td>
                    <td><span class="badge bg-danger">Close</span></td>
                    <td>
                        <a href="{{ url('/status-source/11') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/11/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(11)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>12</td>
                    <td>Booked</td>
                    <td><span class="badge bg-success">Active</span></td>
                    <td>
                        <a href="{{ url('/status-source/12') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/12/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(12)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>13</td>
                    <td>Number Not Contactable</td>
                    <td><span class="badge bg-danger">Close</span></td>
                    <td>
                        <a href="{{ url('/status-source/13') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/status-source/13/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(13)">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        <nav aria-label="Status Source pagination">
            <ul class="pagination justify-content-center mb-0" id="pagination">
                <!-- Pagination will be generated by JavaScript -->
            </ul>
        </nav>
        <div class="text-center mt-2">
            <small class="text-muted" id="pageInfo">Showing 1-10 of 15 results</small>
        </div>
    </div>
</div>

<script>
const itemsPerPage = 10;
const totalItems = 15;
const totalPages = Math.ceil(totalItems / itemsPerPage);
let currentPage = 1;

function showPage(page) {
    const rows = document.querySelectorAll('tbody tr');
    const start = (page - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    
    rows.forEach((row, index) => {
        if (index >= start && index < end) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    updatePagination(page);
    updatePageInfo(page);
}

function updatePagination(page) {
    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';
    
    // Previous button
    if (page > 1) {
        pagination.innerHTML += `
            <li class="page-item">
                <a class="page-link" href="#" onclick="goToPage(${page - 1})">Previous</a>
            </li>
        `;
    }
    
    // Page numbers
    for (let i = 1; i <= totalPages; i++) {
        const activeClass = i === page ? 'active' : '';
        pagination.innerHTML += `
            <li class="page-item ${activeClass}">
                <a class="page-link" href="#" onclick="goToPage(${i})">${i}</a>
            </li>
        `;
    }
    
    // Next button
    if (page < totalPages) {
        pagination.innerHTML += `
            <li class="page-item">
                <a class="page-link" href="#" onclick="goToPage(${page + 1})">Next</a>
            </li>
        `;
    }
}

function updatePageInfo(page) {
    const start = (page - 1) * itemsPerPage + 1;
    const end = Math.min(page * itemsPerPage, totalItems);
    document.getElementById('pageInfo').textContent = `Showing ${start}-${end} of ${totalItems} results`;
}

function goToPage(page) {
    if (page >= 1 && page <= totalPages) {
        currentPage = page;
        showPage(page);
    }
}

function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this status source?')) {
        alert('Status source deleted successfully!');
        // Here you would typically make an AJAX call to delete the item
        // For now, we'll just show a success message
    }
}

// Initialize pagination on page load
document.addEventListener('DOMContentLoaded', function() {
    showPage(1);
});
</script>
@endsection