@forelse($leads as $lead)
    <tr>
        <td>{{ $lead->id }}</td>
        <td>
            @if($lead->leadType)
                @php
                    $typeName = strtolower($lead->leadType->name);
                    $badgeClass = match($typeName) {
                        'hot' => 'badge bg-label-danger',
                        'warm' => 'badge bg-label-warning',
                        'cold' => 'badge bg-label-info',
                        default => 'badge bg-label-secondary'
                    };
                @endphp
                <span class="{{ $badgeClass }}">{{ $lead->leadType->name }}</span>
            @else
                -
            @endif
        </td>
        <td>{{ $lead->leadSource->campaign ?? '-' }}</td>
        <td>
            @if($lead->leadStatus)
                @php
                    $badgeClass = match(strtolower($lead->leadStatus->name)) {
                        'new' => 'badge bg-label-primary',
                        'contacted' => 'badge bg-label-secondary',
                        'qualified' => 'badge bg-label-success',
                        'unqualified' => 'badge bg-label-warning',
                        'converted' => 'badge bg-label-info',
                        'lost' => 'badge bg-label-danger',
                        default => 'badge bg-label-secondary'
                    };
                @endphp
                <span class="{{ $badgeClass }}">{{ $lead->leadStatus->name }}</span>
            @else
                -
            @endif
        </td>
        <td>{{ $lead->created_at->format('d/m/Y') }}</td>
        <td>{{ $lead->first_name }} {{ $lead->last_name }}</td>
        <td>{{ $lead->mobile_no ?? '-' }}</td>
        <td>{{ $lead->company?->name ?? '-' }}</td>
        <td>{{ $lead->city ?? '-' }}</td>
        <td>{{ $lead->next_follow_up ? $lead->next_follow_up->format('d/m/Y') : '-' }}</td>
        <td>
            @if($lead->status == 'active')
                <span class="badge bg-success">Active</span>
            @else
                {{-- Treat inactive leads as Draft so they can be reused and submitted later --}}
                <span class="badge bg-warning text-dark">Draft</span>
            @endif
        </td>
        <td>
            <div class="dropdown">
                <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class='bx bx-dots-vertical-rounded'></i>
                </button>
                <div class="dropdown-menu">
                    @can('leads:view')
                    <a class="dropdown-item" href="{{ route('leads.show', $lead->id) }}">
                        <i class='bx bx-show me-1'></i> View
                    </a>
                    @endcan
                    @can('leads:edit')
                    <a class="dropdown-item" href="{{ route('leads.edit', $lead->id) }}">
                        <i class='bx bx-edit me-1'></i> Edit
                    </a>
                    <a class="dropdown-item" href="{{ route('leads.edit', $lead->id) }}#assignment">
                        <i class='bx bx-user-check me-1'></i> Assign to Sales Person
                    </a>
                    @endcan
                    @can('leads:delete')
                    <form action="{{ route('leads.destroy', $lead->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure you want to delete this lead?')">
                            <i class='bx bx-trash me-1'></i> Delete
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="12" class="text-center">No leads found</td>
    </tr>
@endforelse
