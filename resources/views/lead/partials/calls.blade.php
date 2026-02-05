<div class="mb-3">
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCallModal">
        <i class='bx bx-plus'></i> Log Call
    </button>
</div>

<div id="calls-list-container">
    <div class="table-responsive">
        <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Call Date</th>
                <th>Subject</th>
                <th>Number</th>
                <th>Type</th>
                <th>Duration (min)</th>
                <th>Message</th>
                <th>Logged By</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($lead->calls as $call)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $call->call_date->format('d/m/Y') }}</td>
                    <td>{{ $call->subject ?? '-' }}</td>
                    <td>{{ $call->number }}</td>
                    <td>
                        <span class="badge bg-{{ $call->type == 'incoming' ? 'success' : 'info' }}">
                            {{ ucfirst($call->type) }}
                        </span>
                    </td>
                    <td>{{ $call->duration ?? '-' }}</td>
                    <td>{{ Str::limit($call->message, 50) }}</td>
                    <td>{{ $call->creator->name ?? '-' }}</td>
                    <td>
                        <form action="{{ route('leads.calls.destroy', $call->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this call?')">
                                <i class='bx bx-trash'></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">No calls logged</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Call Modal -->
<div class="modal fade" id="addCallModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="callForm" action="{{ route('leads.calls.store', $lead->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Log Call</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Call Date <span class="text-danger">*</span></label>
                            <input type="date" name="call_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Number <span class="text-danger">*</span></label>
                            <input type="text" name="number" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="incoming">Incoming</option>
                                <option value="outgoing">Outgoing</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Duration (minutes)</label>
                            <input type="number" name="duration" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Subject</label>
                            <input type="text" name="subject" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveCallBtn">
                        <span class="btn-text">Save Call</span>
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('page-scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const callForm = document.getElementById('callForm');
    const saveBtn = document.getElementById('saveCallBtn');
    const modal = new bootstrap.Modal(document.getElementById('addCallModal'));
    
    if (callForm) {
        callForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loader
            const btnText = saveBtn.querySelector('.btn-text');
            const spinner = saveBtn.querySelector('.spinner-border');
            btnText.classList.add('d-none');
            spinner.classList.remove('d-none');
            saveBtn.disabled = true;
            
            // Get form data
            const formData = new FormData(this);
            
            // Submit via AJAX
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal
                    modal.hide();
                    
                    // Reset form
                    callForm.reset();
                    
                    // Refresh only the calls list
                    fetch(window.location.href)
                        .then(response => response.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            const newContent = doc.querySelector('#calls-list-container');
                            if (newContent) {
                                document.querySelector('#calls-list-container').innerHTML = newContent.innerHTML;
                            }
                        });
                } else {
                    alert(data.message || 'An error occurred');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while logging the call');
            })
            .finally(() => {
                // Hide loader
                btnText.classList.remove('d-none');
                spinner.classList.add('d-none');
                saveBtn.disabled = false;
            });
        });
    }
});
</script>
@endpush
