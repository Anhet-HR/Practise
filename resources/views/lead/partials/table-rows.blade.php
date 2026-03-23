@forelse($leads as $lead)
    @php
        $typeName   = strtolower($lead->leadType->name ?? '');
        $badgeClass = match($typeName) {
            'hot'  => 'badge bg-label-danger',
            'warm' => 'badge bg-label-warning',
            'cold' => 'badge bg-label-info',
            default => 'badge bg-label-secondary',
        };
        $statusHtml = match($lead->status) {
            'closed' => '<span class="badge bg-label-danger">Closed</span>',
            'active' => '<span class="badge bg-success">Active</span>',
            default  => '<span class="badge bg-warning text-dark">Draft</span>',
        };
        $teleCaller      = $lead->primaryTeleCaller();
        $salesConsultant = $lead->primarySalesConsultant();
    @endphp
    <tr>
        <td>{{ $lead->id }}</td>
        <td>
            @if($lead->leadType)
                <span class="{{ $badgeClass }}">{{ $lead->leadType->name }}</span>
            @else
                -
            @endif
        </td>
        <td>{{ $lead->leadSource->campaign ?? '-' }}</td>
        <td>{{ $lead->created_at->format('d/m/Y') }}</td>
        <td>{{ $lead->first_name . ' ' . $lead->last_name }}</td>
        <td>{{ $lead->mobile_no ?? '-' }}</td>
        <td>{{ $lead->company?->name ?? '-' }}</td>
        <td>{{ $lead->city ?? '-' }}</td>
        <td>{{ $lead->next_follow_up ? $lead->next_follow_up->format('d/m/Y') : '-' }}</td>
        <td>
            @if($teleCaller)
                {{ $teleCaller->name }}
            @else
                <span class="text-muted">Unassigned</span>
            @endif
        </td>
        <td>
            @if($salesConsultant)
                {{ $salesConsultant->name }}
            @else
                <span class="text-muted">Not set</span>
            @endif
        </td>
        <td>{!! $statusHtml !!}</td>
        <td>@include('lead.partials.table-row-actions', ['lead' => $lead])</td>
    </tr>
@empty
    <tr>
        <td colspan="13" class="text-center text-muted py-4">No leads found.</td>
    </tr>
@endforelse
