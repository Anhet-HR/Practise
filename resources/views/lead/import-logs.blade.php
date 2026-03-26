@extends('layouts/contentNavbarLayout')

@section('title', 'Lead import logs')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
    <a href="{{ route('leads.index') }}" class="text-muted">Leads</a>
    <span class="text-muted fw-normal">/</span>
    Lead import logs
</h4>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="{{ route('leads.import.logs') }}" class="row g-2 align-items-end">
            <div class="col-md-6 col-lg-5">
                <label class="form-label mb-0" for="batchFilter">Filter by batch ID</label>
                <input id="batchFilter" type="text" name="batch" value="{{ $batchFilter }}" class="form-control form-control-sm" placeholder="e.g. lead_import_67d2…">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm">Apply</button>
            </div>
            @if($batchFilter !== '')
                <div class="col-auto">
                    <a href="{{ route('leads.import.logs') }}" class="btn btn-outline-secondary btn-sm">Clear</a>
                </div>
            @endif
        </form>
        <p class="text-muted small mb-0 mt-2">Each bulk upload gets a batch ID. Log entries include row numbers, CSV data, and validation messages for skipped rows.</p>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Import activity</h5>
        <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary">Back to leads</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 11rem;">When</th>
                    <th style="width: 5rem;">Level</th>
                    <th>Message</th>
                    <th style="width: 8rem;">Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    @php
                        $levelClass = match ($log->level) {
                            'error' => 'danger',
                            'warning' => 'warning',
                            default => 'info',
                        };
                        $hasData = filled($log->data);
                    @endphp
                    <tr>
                        <td class="text-nowrap small">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td><span class="badge bg-label-{{ $levelClass }}{{ $log->level === 'warning' ? ' text-dark' : '' }}">{{ $log->level }}</span></td>
                        <td>{{ $log->message }}</td>
                        <td>
                            @if($hasData)
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#log-data-{{ $log->id }}" aria-expanded="false">
                                    Show
                                </button>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                    @if($hasData)
                        <tr class="collapse bg-light" id="log-data-{{ $log->id }}">
                            <td colspan="4" class="border-0 pt-0 pb-3">
                                <pre class="mb-0 p-3 rounded border small text-start overflow-auto" style="max-height: 320px;">{{ json_encode($log->data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No lead import logs yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="card-body pt-0">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
