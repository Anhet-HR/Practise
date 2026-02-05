@extends('layouts/contentNavbarLayout')

@section('title', 'Leads')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
  Leads Management
</h4>

@if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Lead List</h5>
        @can('leads:create')
        <a href="{{route('leads.create')}}" class="btn btn-primary">
            <i class='bx bx-plus'></i> Add Lead
        </a>
        @endcan
    </div>

    <div class="card-body">
        <!-- Filters -->
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="form-label">Lead Type</label>
                <select id="filterType" class="form-select">
                    <option value="">All Types</option>
                    @foreach($leadTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Lead Source</label>
                <select id="filterSource" class="form-select">
                    <option value="">All Sources</option>
                    @foreach($leadSources as $source)
                        <option value="{{ $source->id }}">{{ $source->campaign }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Lead Status</label>
                <select id="filterStatus" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach($leadStatuses as $status)
                        <option value="{{ $status->id }}">{{ $status->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex gap-2">
                    <button type="button" id="applyFilters" class="btn btn-primary flex-fill">
                        <i class='bx bx-filter'></i> Filter
                    </button>
                    <button type="button" id="resetFilters" class="btn btn-secondary flex-fill">
                        <i class='bx bx-reset'></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>TYPE</th>
                    <th>SOURCE</th>
                    <th>STATUS</th>
                    <th>DATE</th>
                    <th>NAME</th>
                    <th>MOBILE</th>
                    <th>COMPANY</th>
                    <th>CITY</th>
                    <th>NEXT FOLLOW UP</th>
                    <th>ACTIVE STATUS</th>
                    <th width="120">ACTION</th>
                </tr>
            </thead>
            <tbody id="leadsTableBody">
                <tr>
                    <td colspan="12" class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <div class="card-footer" id="paginationContainer">
    </div>
</div>
@endsection

@section('page-style')
<style>
.table th {
    white-space: nowrap;
}
</style>
@endsection

@section('page-script')
<script>
// Wait for jQuery to be available (Vite loads asynchronously)
(function checkJQuery() {
    if (typeof jQuery !== 'undefined') {
        // jQuery is ready, initialize page
        initializePage();
    } else {
        // jQuery not ready yet, wait
        setTimeout(checkJQuery, 50);
    }
})();

function initializePage() {
let currentPage = 1;

function loadLeads(page = 1) {
    const formData = {
        lead_type_id: $('#filterType').val(),
        lead_source_id: $('#filterSource').val(),
        lead_status_id: $('#filterStatus').val(),
        page: page
    };

    // Show loading state
    $('#leadsTableBody').html(`
        <tr>
            <td colspan="12" class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </td>
        </tr>
    `);

    $.ajax({
        url: '{{ route('leads.data') }}',
        type: 'POST',
        data: formData,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                $('#leadsTableBody').html(response.html);
                $('#paginationContainer').html(response.pagination);
                currentPage = page;
                
                // Attach click handlers to pagination links
                attachPaginationHandlers();
            }
        },
        error: function(xhr) {
            $('#leadsTableBody').html(`
                <tr>
                    <td colspan="12" class="text-center text-danger">
                        Error loading data. Please try again.
                    </td>
                </tr>
            `);
        }
    });
}

function attachPaginationHandlers() {
    $('#paginationContainer').off('click', 'a').on('click', 'a', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        if (url) {
            const page = new URL(url).searchParams.get('page') || 1;
            loadLeads(page);
        }
    });
}

$(document).ready(function() {
    // Load initial data
    loadLeads(1);

    // Apply filters
    $('#applyFilters').on('click', function() {
        loadLeads(1);
    });

    // Reset filters
    $('#resetFilters').on('click', function() {
        $('#filterType, #filterSource, #filterStatus').val('');
        loadLeads(1);
    });

    // Allow Enter key to apply filters
    $('#filterType, #filterSource, #filterStatus').on('keypress', function(e) {
        if (e.which === 13) {
            loadLeads(1);
        }
    });
});
} // End initializePage
</script>
@endsection
