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
                    <th>DATE</th>
                    <th>NAME</th>
                    <th>MOBILE</th>
                    <th>COMPANY</th>
                    <th>CITY</th>
                    <th>NEXT FOLLOW UP</th>
                    <th>ASSIGNED TO</th>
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

@can('leads:edit')
@include('lead.partials.assign-modal', ['companies' => $companies ?? collect()])
@endcan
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
        $('#filterType, #filterSource').val('');
        loadLeads(1);
    });

    // Allow Enter key to apply filters
    $('#filterType, #filterSource').on('keypress', function(e) {
        if (e.which === 13) {
            loadLeads(1);
        }
    });

    // Assign Lead Modal (delegated - rows loaded via AJAX)
    $(document).on('click', '.assign-lead-btn', function(e) {
        e.preventDefault();
        const leadId = $(this).data('lead-id');
        const leadCompanyId = $(this).data('lead-company-id') || '';
        const leadLocationId = $(this).data('lead-location-id') || '';
        if (!leadId) return;
        $('#assignLeadId').val(leadId);
        $('#assignModalError').addClass('d-none').text('');
        $('#assignModalNoCompany').addClass('d-none');
        $('#assignLocationId').html('<option value="">Select Location first</option>').prop('disabled', true);
        $('#assignAssignedTo').html('<option value="">Select Sales Person</option>').prop('disabled', true);
        $('#assignSubmitBtn').prop('disabled', true);

        if (leadCompanyId) {
            $('#assignCompanyId').val(leadCompanyId);
            $('#assignCompanyId').trigger('change');
            if (leadLocationId) {
                setTimeout(function() {
                    $('#assignLocationId').val(leadLocationId).trigger('change');
                }, 400);
            }
        } else {
            $('#assignCompanyId').val('');
            $('#assignModalNoCompany').removeClass('d-none');
        }
        new bootstrap.Modal(document.getElementById('assignLeadModal')).show();
    });

    // Company -> Location cascade
    $(document).on('change', '#assignCompanyId', function() {
        $('#assignModalNoCompany').addClass('d-none');
        $('#assignModalError').addClass('d-none');
        const companyId = $(this).val();
        $('#assignLocationId').html('<option value="">Select Location</option>').prop('disabled', !companyId);
        $('#assignAssignedTo').html('<option value="">Select Sales Person</option>').prop('disabled', true);
        $('#assignSubmitBtn').prop('disabled', true);
        if (companyId) {
            $('#assignLocationId').html('<option value="">Loading...</option>');
            $.get('/leads/ajax/locations/' + companyId, function(data) {
                $('#assignLocationId').html('<option value="">Select Location</option>').prop('disabled', false);
                data.forEach(function(loc) {
                    $('#assignLocationId').append('<option value="' + loc.id + '">' + loc.name + (loc.state ? ', ' + loc.state : '') + '</option>');
                });
            }).fail(function() {
                $('#assignLocationId').html('<option value="">Error loading locations</option>');
            });
        }
    });

    // Location -> Sales Person cascade
    $('#assignLocationId').on('change', function() {
        const locationId = $(this).val();
        $('#assignAssignedTo').html('<option value="">Select Sales Person</option>').prop('disabled', !locationId);
        $('#assignSubmitBtn').prop('disabled', true);
        if (locationId) {
            $('#assignAssignedTo').html('<option value="">Loading...</option>');
            $.get('/leads/ajax/sales-consultants/' + locationId, function(data) {
                $('#assignAssignedTo').html('<option value="">Select Sales Person</option>').prop('disabled', false);
                data.forEach(function(c) {
                    $('#assignAssignedTo').append('<option value="' + c.id + '">' + c.name + ' (' + (c.email || '') + ')</option>');
                });
            }).fail(function() {
                $('#assignAssignedTo').html('<option value="">Error loading sales persons</option>');
            });
        }
    });

    // Enable Assign button when all three selected
    $(document).on('change', '#assignLocationId, #assignAssignedTo, #assignCompanyId', function() {
        const ok = $('#assignCompanyId').val() && $('#assignLocationId').val() && $('#assignAssignedTo').val();
        $('#assignSubmitBtn').prop('disabled', !ok);
    });

    // Assign submit
    $(document).on('click', '#assignSubmitBtn', function() {
        const leadId = $('#assignLeadId').val();
        const companyId = $('#assignCompanyId').val();
        const locationId = $('#assignLocationId').val();
        const assignedTo = $('#assignAssignedTo').val();
        if (!companyId) {
            $('#assignModalError').text('Please select a company.').removeClass('d-none');
            return;
        }
        if (!leadId || !locationId || !assignedTo) return;
        const $btn = $(this);
        $btn.prop('disabled', true);
        $('#assignModalError').addClass('d-none');
        $.ajax({
            url: '/leads/' + leadId + '/assign',
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                company_id: companyId,
                location_id: locationId,
                assigned_to: assignedTo
            },
            success: function(res) {
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('assignLeadModal')).hide();
                    loadLeads(currentPage);
                    if (typeof Toast !== 'undefined') {
                        Toast.create('success', res.message);
                    } else {
                        alert(res.message);
                    }
                } else {
                    $('#assignModalError').text(res.message || 'Assign failed').removeClass('d-none');
                    $btn.prop('disabled', false);
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Unable to assign. Please try again.';
                $('#assignModalError').text(msg).removeClass('d-none');
                $btn.prop('disabled', false);
            }
        });
    });
});
} // End initializePage
</script>
@endsection
