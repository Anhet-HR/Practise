{{-- Assign to Sales Person Modal - requires $companies to be passed --}}
<div class="modal fade" id="assignLeadModal" tabindex="-1" aria-labelledby="assignLeadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignLeadModalLabel">
                    <i class='bx bx-user-check me-2'></i>Assign to Sales Person
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="assignModalError" class="alert alert-danger d-none" role="alert"></div>
                <div id="assignModalNoCompany" class="alert alert-warning d-none" role="alert">
                    <i class='bx bx-info-circle me-2'></i>This lead has no company selected. Please select a company below to continue.
                </div>
                <input type="hidden" id="assignLeadId" value="">
                <div class="mb-3">
                    <label class="form-label">Company <span class="text-danger">*</span></label>
                    <select id="assignCompanyId" class="form-select" required>
                        <option value="">Select Company</option>
                        @foreach($companies ?? [] as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Location <span class="text-danger">*</span></label>
                    <select id="assignLocationId" class="form-select" required disabled>
                        <option value="">Select Location first</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Sales Person <span class="text-danger">*</span></label>
                    <select id="assignAssignedTo" class="form-select" required disabled>
                        <option value="">Select Sales Person</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="assignSubmitBtn" class="btn btn-primary" disabled>
                    <i class='bx bx-check me-1'></i> Assign
                </button>
            </div>
        </div>
    </div>
</div>
