@extends('layouts/contentNavbarLayout')

@section('title', 'Lead Sources')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
  Lead Sources
</h4>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5 class="mb-0">Lead Sources List</h5>
        <a href="{{ url('/lead-sources/create') }}" class="btn btn-primary">
            Add Lead Source
        </a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Campaign</th>
                    <th>Enquiry Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Tele-In Sources -->
                <tr>
                    <td>1</td>
                    <td>Outbound Calls</td>
                    <td><span class="badge bg-primary">Tele-In</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/1') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/1/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(1)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Inbound Calls</td>
                    <td><span class="badge bg-primary">Tele-In</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/2') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/2/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(2)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Reference</td>
                    <td><span class="badge bg-primary">Tele-In</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/3') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/3/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(3)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Activation</td>
                    <td><span class="badge bg-primary">Tele-In</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/4') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/4/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(4)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Virtual Calls</td>
                    <td><span class="badge bg-primary">Tele-In</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/5') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/5/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(5)">Delete</button>
                    </td>
                </tr>

                <!-- Digital Sources -->
                <tr>
                    <td>6</td>
                    <td>Dealer Website</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/6') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/6/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(6)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>Cardekho</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/7') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/7/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(7)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>Hyperlocal</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/8') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/8/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(8)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>MRC</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/9') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/9/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(9)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>Facebook</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/10') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/10/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(10)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>11</td>
                    <td>Google</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/11') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/11/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(11)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>12</td>
                    <td>Justdial</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/12') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/12/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(12)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>13</td>
                    <td>Walk-In</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/13') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/13/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(13)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>14</td>
                    <td>Carwale</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/14') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/14/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(14)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>15</td>
                    <td>M&M Marketing</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/15') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/15/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(15)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>16</td>
                    <td>91 Wheels</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/16') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/16/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(16)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>17</td>
                    <td>Workshop</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/17') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/17/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(17)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>18</td>
                    <td>Promoters</td>
                    <td><span class="badge bg-success">Digital</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/18') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/18/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(18)">Delete</button>
                    </td>
                </tr>

                <!-- Walk-In -->
                <tr>
                    <td>19</td>
                    <td>Walk-In</td>
                    <td><span class="badge bg-warning">Walk-In</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/19') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/19/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(19)">Delete</button>
                    </td>
                </tr>

                <!-- Field Sources -->
                <tr>
                    <td>20</td>
                    <td>Exchange Mela</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/20') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/20/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(20)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>21</td>
                    <td>Expo</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/21') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/21/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(21)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>22</td>
                    <td>Exhibitions</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/22') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/22/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(22)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>23</td>
                    <td>Bank Display</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/23') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/23/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(23)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>24</td>
                    <td>Handbill</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/24') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/24/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(24)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>25</td>
                    <td>Notice Inserter</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/25') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/25/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(25)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>26</td>
                    <td>Walkers</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/26') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/26/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(26)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>27</td>
                    <td>Campaign</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/27') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/27/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(27)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>28</td>
                    <td>Apartment</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/28') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/28/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(28)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>29</td>
                    <td>Activity</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/29') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/29/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(29)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>30</td>
                    <td>Service Display</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/30') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/30/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(30)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>31</td>
                    <td>Road Show</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/31') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/31/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(31)">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>32</td>
                    <td>Mall Activity</td>
                    <td><span class="badge bg-danger">Field</span></td>
                    <td>
                        <a href="{{ url('/lead-sources/32') }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ url('/lead-sources/32/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(32)">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        <nav aria-label="Lead Sources pagination">
            <ul class="pagination justify-content-center mb-0" id="pagination">
                <!-- Pagination will be generated by JavaScript -->
            </ul>
        </nav>
        <div class="text-center mt-2">
            <small class="text-muted" id="pageInfo">Showing 1-10 of 32 results</small>
        </div>
    </div>
</div>

<script>
const itemsPerPage = 10;
const totalItems = 32;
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
    if (confirm('Are you sure you want to delete this lead source?')) {
        alert('Lead source deleted successfully!');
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

@section('page-script')
<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this lead source?')) {
        alert('Lead source deleted successfully! (Static demo)');
    }
}
</script>
@endsection