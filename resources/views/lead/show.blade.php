@extends('layouts/contentNavbarLayout')

@section('title', 'Lead Details')

@section('content')
<h4 class="py-3 breadcrumb-wrapper mb-4">
  <span class="text-muted fw-light">Leads /</span> Lead Details
</h4>

@if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Lead Header -->
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h5 class="mb-1">{{ $lead->first_name }} {{ $lead->last_name }}</h5>
                <p class="mb-2 text-muted">
                    {{ $lead->mobile_no ?? '-' }}
                    @if($lead->company) @ {{ $lead->company?->name }} @endif
                </p>
                <div class="d-flex gap-2 flex-wrap">
                    @if($lead->leadType)
                        <span class="badge bg-label-primary">{{ $lead->leadType->name }}</span>
                    @endif
                    @if($lead->leadSource)
                        <span class="badge bg-label-info">{{ $lead->leadSource->campaign }}</span>
                    @endif
                    @php
                        // Record-level status: active = Active, inactive = Draft, closed = Closed
                        $recordStatus = $lead->status ?? 'active';
                    @endphp
                    @if($recordStatus === 'closed')
                        <span class="badge bg-label-danger">Closed</span>
                    @elseif($recordStatus === 'active')
                        <span class="badge bg-label-success">Active</span>
                    @else
                        <span class="badge bg-label-warning text-dark">Draft</span>
                    @endif
                </div>
            </div>
            <div class="d-flex gap-2">
                @can('leads:edit')
                <a href="{{ route('leads.edit', $lead->id) }}" class="btn btn-primary btn-sm">
                    <i class='bx bx-edit'></i> Edit
                </a>
                @endcan
                <a href="{{ route('leads.index') }}" class="btn btn-secondary btn-sm">
                    <i class='bx bx-arrow-back'></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Tabbed Content -->
<div class="card">
    <div class="card-body">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#profile" aria-controls="profile" aria-selected="true">
                    <i class='bx bx-user'></i> Profile
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#attachments" aria-controls="attachments" aria-selected="false">
                    <i class='bx bx-paperclip'></i> Attachments
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#calls" aria-controls="calls" aria-selected="false">
                    <i class='bx bx-phone'></i> Follow-ups
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#activities" aria-controls="activities" aria-selected="false">
                    <i class='bx bx-list-ul'></i> Activities
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#notes" aria-controls="notes" aria-selected="false">
                    <i class='bx bx-note'></i> Notes
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tasks" aria-controls="tasks" aria-selected="false">
                    <i class='bx bx-task'></i> Tasks
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#reminders" aria-controls="reminders" aria-selected="false">
                    <i class='bx bx-bell'></i> Reminders
                </button>
            </li>
            <li class="nav-item">
                <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tags" aria-controls="tags" aria-selected="false">
                    <i class='bx bx-purchase-tag'></i> Tags
                </button>
            </li>
        </ul>

        <div class="tab-content mt-3">
            <!-- Profile Tab -->
            <div class="tab-pane fade show active" id="profile" role="tabpanel">
                @include('lead.partials.profile')
            </div>

            <!-- Attachments Tab -->
            <div class="tab-pane fade" id="attachments" role="tabpanel">
                @include('lead.partials.attachments')
            </div>

            <!-- Calls Tab -->
            <div class="tab-pane fade" id="calls" role="tabpanel">
                @include('lead.partials.calls')
            </div>

            <!-- Activities Tab -->
            <div class="tab-pane fade" id="activities" role="tabpanel">
                @include('lead.partials.activities')
            </div>

            <!-- Notes Tab -->
            <div class="tab-pane fade" id="notes" role="tabpanel">
                @include('lead.partials.notes')
            </div>

            <!-- Tasks Tab -->
            <div class="tab-pane fade" id="tasks" role="tabpanel">
                @include('lead.partials.tasks')
            </div>

            <!-- Reminders Tab -->
            <div class="tab-pane fade" id="reminders" role="tabpanel">
                @include('lead.partials.reminders')
            </div>

            <!-- Tags Tab -->
            <div class="tab-pane fade" id="tags" role="tabpanel">
                @include('lead.partials.tags')
            </div>
        </div>
    </div>
</div>
@endsection
