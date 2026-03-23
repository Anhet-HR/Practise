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
        <div class="d-flex gap-2 align-items-center">
            <a href="{{ route('leads.import.template') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bx bx-download me-1"></i> Sample CSV
            </a>
            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#leadImportForm" aria-expanded="false" aria-controls="leadImportForm">
                <i class="bx bx-upload me-1"></i> Bulk Import
            </button>
            <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="collapse" data-bs-target="#userDataUploadForm" aria-expanded="false" aria-controls="userDataUploadForm">
                <i class="bx bx-cloud-upload me-1"></i> Upload User Data
            </button>
            <a href="{{route('leads.create')}}" class="btn btn-primary btn-sm">
                <i class='bx bx-plus'></i> Add Lead
            </a>
        </div>
        @endcan
    </div>

    @can('leads:create')
    <div class="collapse border-top" id="leadImportForm">
        <div class="card-body border-bottom">
            <form method="POST" action="{{ route('leads.import') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-6 col-lg-4">
                    <label class="form-label" for="leadImportFile">Select CSV file</label>
                    <input id="leadImportFile" type="file" name="file" accept=".csv" class="form-control" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-upload me-1"></i> Upload & Import
                    </button>
                </div>
                <div class="col-12">
                    <small class="text-muted">Only CSV files matching the Sample CSV template format are supported.</small>
                </div>
            </form>
        </div>
    </div>

    <div class="collapse border-top" id="userDataUploadForm">
        <div class="card-body border-bottom">
            <form method="POST" action="{{ route('leads.user-data.upload') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-4">
                    <label class="form-label" for="userDataLeadResponse">Lead Response <span class="text-danger">*</span></label>
                    <select id="userDataLeadResponse" name="status_source_id" class="form-select" required>
                        <option value="">-- Select Lead Response --</option>
                        @foreach($statusSources as $source)
                            <option value="{{ $source->id }}">
                                {{ $source->response }}{{ $source->leadStatus ? ' (' . $source->leadStatus->name . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="userDataFile">Select CSV file <span class="text-danger">*</span></label>
                    <input id="userDataFile" type="file" name="file" accept=".csv" class="form-control" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-warning">
                        <i class="bx bx-cloud-upload me-1"></i> Upload & Update
                    </button>
                </div>
                <div class="col-12">
                    <small class="text-muted">
                        Matches leads by mobile number and vehicle model, then updates their lead response.
                        <a href="{{ route('leads.user-data.template') }}" class="ms-1">
                            <i class="bx bx-download me-1"></i>Download sample file
                        </a>
                    </small>
                </div>
            </form>
        </div>
    </div>
    @endcan

    <div class="card-body">
        <!-- Filters -->
        <div class="row g-3 mb-3">
            <div class="col-12 col-md-3">
                <label class="form-label">Search</label>
                <input type="text" id="searchInput" class="form-control" placeholder="Name, Mobile, City...">
            </div>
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
        <table class="table table-hover">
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
                    <th>TELE-CALLER</th>
                    <th>SALES CONSULTANT</th>
                    <th>ACTIVE STATUS</th>
                    <th width="120">ACTION</th>
                </tr>
            </thead>
            <tbody id="leadsTableBody">
                <tr>
                    <td colspan="13" class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card-footer" id="paginationContainer"></div>
</div>

@can('leads:assign')
@include('lead.partials.assign-modal', ['companies' => $companies ?? collect()])
@endcan
@endsection

@section('page-style')
<style>
.table th { white-space: nowrap; }
</style>
@endsection

@section('page-script')
<script>
const isSuperAdmin = {{ auth()->user()->hasRole('superadmin') ? 'true' : 'false' }};

(function checkJQuery() {
    if (typeof jQuery !== 'undefined') {
        initializePage();
    } else {
        setTimeout(checkJQuery, 50);
    }
})();

function initializePage() {

    function loadLeads(page) {
        page = page || 1;
        $('#leadsTableBody').html(
            '<tr><td colspan="13" class="text-center">' +
            '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>' +
            '</td></tr>'
        );

        $.ajax({
            url: '{{ route('leads.data') }}',
            type: 'POST',
            data: {
                search:         $('#searchInput').val(),
                lead_type_id:   $('#filterType').val(),
                lead_source_id: $('#filterSource').val(),
                page:           page
            },
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function(response) {
                if (response.success) {
                    $('#leadsTableBody').html(response.html);
                    $('#paginationContainer').html(response.pagination);
                    attachPaginationHandlers();
                }
            },
            error: function() {
                $('#leadsTableBody').html(
                    '<tr><td colspan="13" class="text-center text-danger">Error loading data. Please try again.</td></tr>'
                );
                $('#paginationContainer').html('');
            }
        });
    }

    function attachPaginationHandlers() {
        $('#paginationContainer').off('click', 'a').on('click', 'a', function(e) {
            e.preventDefault();
            const url   = $(this).attr('href');
            const match = url ? url.match(/page=(\d+)/) : null;
            loadLeads(match ? parseInt(match[1], 10) : 1);
        });
    }

    $(document).ready(function() {
        loadLeads(1);

        $('#applyFilters').on('click', function() {
            loadLeads(1);
        });

        $('#resetFilters').on('click', function() {
            $('#searchInput').val('');
            $('#filterType, #filterSource').val('');
            loadLeads(1);
        });

        $('#searchInput').on('keypress', function(e) {
            if (e.which === 13) loadLeads(1);
        });

        // Assign Lead Modal
        $(document).on('click', '.assign-lead-btn', function(e) {
            e.preventDefault();
            const leadId                = $(this).data('lead-id');
            const leadCompanyId         = $(this).data('lead-company-id') || '';
            const leadLocationId        = $(this).data('lead-location-id') || '';
            const leadTeleCallerId      = $(this).data('lead-tele-caller-id') || '';
            const leadSalesConsultantId = $(this).data('lead-sales-consultant-id') || '';
            const currentUserId         = $(this).data('current-user-id') || '';
            if (!leadId) return;

            $('#assignLeadId').val(leadId);
            $('#assignModalError').addClass('d-none').text('');
            $('#assignModalNoCompany').addClass('d-none');
            $('#assignLocationId').html('<option value="">Select Location first</option>').prop('disabled', true);
            $('#assignTeleCallerId').html('<option value="">Select Tele-caller</option>').prop('disabled', true);
            $('#assignSalesConsultantId').html('<option value="">Select Sales Consultant (optional)</option>').prop('disabled', true);
            $('#assignSubmitBtn').prop('disabled', true);

            window.assignLeadCurrentUserId = currentUserId;
            window.assignLeadPreload = (leadTeleCallerId || leadSalesConsultantId)
                ? { teleCallerId: leadTeleCallerId, salesConsultantId: leadSalesConsultantId }
                : null;

            if (leadCompanyId) {
                $('#assignCompanyId').val(leadCompanyId).trigger('change');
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
            $('#assignModalNoCompany, #assignModalError').addClass('d-none');
            const companyId = $(this).val();
            $('#assignLocationId').html('<option value="">Select Location</option>').prop('disabled', !companyId);
            $('#assignTeleCallerId').html('<option value="">Select Tele-caller</option>').prop('disabled', true);
            $('#assignSalesConsultantId').html('<option value="">Select Sales Consultant (optional)</option>').prop('disabled', true);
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

        // Location -> Tele-caller & Sales Consultant cascade
        $('#assignLocationId').on('change', function() {
            const locationId = $(this).val();
            $('#assignTeleCallerId').html('<option value="">Select Tele-caller</option>').prop('disabled', !locationId);
            $('#assignSalesConsultantId').html('<option value="">Select Sales Consultant (optional)</option>').prop('disabled', !locationId);
            $('#assignSubmitBtn').prop('disabled', true);
            if (locationId) {
                $('#assignTeleCallerId, #assignSalesConsultantId').html('<option value="">Loading...</option>');
                $.get('/leads/ajax/assignable-users/' + locationId, function(data) {
                    $('#assignTeleCallerId').html('<option value="">Select Tele-caller</option>').prop('disabled', false);
                    (data.tele_callers || []).forEach(function(c) {
                        $('#assignTeleCallerId').append('<option value="' + c.id + '">' + c.name + ' (' + (c.email || '') + ')</option>');
                    });
                    $('#assignSalesConsultantId').html('<option value="">Select Sales Consultant (optional)</option>').prop('disabled', false);
                    (data.sales_consultants || []).forEach(function(c) {
                        $('#assignSalesConsultantId').append('<option value="' + c.id + '">' + c.name + ' (' + (c.email || '') + ')</option>');
                    });

                    const shouldPreload = window.assignLeadPreload && (isSuperAdmin || (window.assignLeadCurrentUserId && String(window.assignLeadPreload.teleCallerId) === String(window.assignLeadCurrentUserId)));
                    if (shouldPreload) {
                        if (window.assignLeadPreload.teleCallerId) $('#assignTeleCallerId').val(window.assignLeadPreload.teleCallerId);
                        if (window.assignLeadPreload.salesConsultantId) $('#assignSalesConsultantId').val(window.assignLeadPreload.salesConsultantId);
                        $('#assignTeleCallerId, #assignSalesConsultantId').trigger('change');
                        window.assignLeadPreload = null;
                    }
                }).fail(function() {
                    $('#assignTeleCallerId').html('<option value="">Error loading tele-callers</option>');
                    $('#assignSalesConsultantId').html('<option value="">Error loading sales consultants</option>');
                });
            }
        });

        // Enable Assign button
        $(document).on('change', '#assignLocationId, #assignTeleCallerId, #assignSalesConsultantId, #assignCompanyId', function() {
            const hasCompany        = $('#assignCompanyId').val();
            const hasLocation       = $('#assignLocationId').val();
            const teleCallerId      = $('#assignTeleCallerId').val();
            const salesConsultantId = $('#assignSalesConsultantId').val();
            const ok = isSuperAdmin
                ? !!(hasCompany && hasLocation && teleCallerId)
                : !!(hasCompany && hasLocation && salesConsultantId);
            $('#assignSubmitBtn').prop('disabled', !ok);
        });

        // Assign submit
        $(document).on('click', '#assignSubmitBtn', function() {
            const leadId            = $('#assignLeadId').val();
            const companyId         = $('#assignCompanyId').val();
            const locationId        = $('#assignLocationId').val();
            const teleCallerId      = $('#assignTeleCallerId').val();
            const salesConsultantId = $('#assignSalesConsultantId').val();
            if (!companyId) { $('#assignModalError').text('Please select a company.').removeClass('d-none'); return; }
            if (!leadId || !locationId) return;

            const $btn = $(this).prop('disabled', true);
            $('#assignModalError').addClass('d-none');

            $.ajax({
                url: '/leads/' + leadId + '/assign',
                type: 'POST',
                data: {
                    _token:               $('meta[name="csrf-token"]').attr('content'),
                    company_id:           companyId,
                    location_id:          locationId,
                    tele_caller_id:       teleCallerId,
                    sales_consultant_id:  salesConsultantId
                },
                success: function(res) {
                    if (res.success) {
                        bootstrap.Modal.getInstance(document.getElementById('assignLeadModal')).hide();
                        loadLeads(1);
                        if (typeof Toast !== 'undefined') Toast.create('success', res.message);
                        else alert(res.message);
                    } else {
                        $('#assignModalError').text(res.message || 'Assign failed').removeClass('d-none');
                        $btn.prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON?.message || 'Unable to assign. Please try again.';
                    $('#assignModalError').text(msg).removeClass('d-none');
                    $btn.prop('disabled', false);
                }
            });
        });
    });
}
</script>
@endsection
