@extends('admin.layouts.app')

@section('title', 'Material Consumptions Directory')

@section('content')
<!-- Page Header -->
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Material Consumptions</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Directory of spare parts issued and consumed by approved repair order job cards using FIFO logic.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.consumptions.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-plus-circle-fill"></i> Issue Materials
        </a>
    </div>
</div>

<!-- Flash messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show bg-success bg-opacity-10 border-success border-opacity-25 text-success rounded-3 mb-4 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Search & Filters Container -->
<div class="glass-card p-4 mb-4">
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Consumptions</h6>
    <form action="{{ route('admin.consumptions.index') }}" method="GET" class="row g-3">
        <!-- Unified General Search -->
        <div class="col-md-4">
            <label for="search" class="form-label text-white-50 fs-7.5 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search code, customer, registration...">
        </div>

        <!-- Job Card No -->
        <div class="col-md-4">
            <label for="job_card_no" class="form-label text-white-50 fs-7.5 fw-medium">Job Card Number</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="job_card_no" name="job_card_no" value="{{ request('job_card_no') }}" placeholder="Filter job card number...">
        </div>

        <!-- Consumption No -->
        <div class="col-md-4">
            <label for="consumption_no" class="form-label text-white-50 fs-7.5 fw-medium">Consumption Number</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="consumption_no" name="consumption_no" value="{{ request('consumption_no') }}" placeholder="Filter issue number...">
        </div>

        <!-- Actions -->
        <div class="col-12 d-flex justify-content-end gap-2 mt-3">
            <a href="{{ route('admin.consumptions.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
                Clear Filters
            </a>
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
                <i class="bi bi-search"></i> Apply Filters
            </button>
        </div>
    </form>
</div>

<!-- Table Data Container -->
<div class="glass-card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                    <th class="py-3 ps-2">Consumption No</th>
                    <th class="py-3">Job Card No</th>
                    <th class="py-3">Customer</th>
                    <th class="py-3">Vehicle</th>
                    <th class="py-3">Issue Date</th>
                    <th class="py-3">Remarks</th>
                    <th class="py-3">Posted By</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($consumptions as $row)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Code -->
                        <td class="py-3 ps-2 fw-bold text-white fw-mono tracking-wide">
                            {{ $row->consumption_no }}
                        </td>
                        <!-- Linked Job Card -->
                        <td class="py-3 fw-semibold text-white fw-mono">
                            <a href="{{ route('admin.job-cards.show', $row->job_card_id) }}" class="text-info text-decoration-none fw-semibold">
                                {{ $row->jobCard->job_card_no }}
                            </a>
                        </td>
                        <!-- Customer -->
                        <td class="py-3 text-white-50">
                            {{ $row->jobCard->customer->customer_name }}
                        </td>
                        <!-- Vehicle -->
                        <td class="py-3 text-white-50 fw-mono">
                            {{ $row->jobCard->vehicle->registration_no }}
                        </td>
                        <!-- Date -->
                        <td class="py-3 text-white-50">
                            {{ \Carbon\Carbon::parse($row->consumption_date)->format('M d, Y') }}
                        </td>
                        <!-- Remarks -->
                        <td class="py-3 text-white-50 small truncate-text" style="max-width: 150px;">
                            {{ $row->remarks ?? '-' }}
                        </td>
                        <!-- Creator -->
                        <td class="py-3 text-white-50">
                            {{ $row->creator->name ?? 'System' }}
                        </td>
                        <!-- Status Dropdown -->
                        <td class="py-3">
                            @php
                                $badgeClasses = [
                                    'Draft' => 'bg-secondary text-white border-secondary',
                                    'Pending Approval' => 'bg-warning text-warning border-warning',
                                    'Approved' => 'bg-success text-success border-success',
                                    'Rejected' => 'bg-danger text-danger border-danger'
                                ];
                                $statuses = ['Draft', 'Pending Approval', 'Approved', 'Rejected'];
                            @endphp
                            <div class="dropdown">
                                <button class="btn btn-xs dropdown-toggle no-caret badge {{ $badgeClasses[$row->status] ?? 'bg-secondary' }} bg-opacity-10 border border-opacity-25 rounded-pill px-2.5 py-1 text-uppercase fw-semibold align-middle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.72rem;">
                                    {{ $row->status ?? 'Pending Approval' }} <i class="bi bi-chevron-down ms-1" style="font-size: 0.6rem;"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-dark border-secondary border-opacity-50 py-1 shadow-lg" style="font-size: 0.8rem; min-width: 150px;">
                                    @foreach($statuses as $st)
                                        <li>
                                            <a class="dropdown-item status-dropdown-item py-1 {{ ($row->status ?? 'Pending Approval') === $st ? 'active bg-primary text-white' : '' }}" href="#" data-id="{{ $row->id }}" data-status="{{ $st }}" data-url="{{ route('admin.consumptions.status-update', $row->id) }}" data-name="Consumption">
                                                {{ $st }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </td>
                        <!-- Actions -->
                        <td class="text-end pe-2">
                            <div class="d-flex justify-content-end gap-1">
                                <!-- View -->
                                <a href="{{ route('admin.consumptions.show', $row) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="View Profile">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <!-- Reverse / Delete -->
                                <form action="{{ route('admin.consumptions.destroy', $row) }}" method="POST" onsubmit="return confirm('Are you sure you want to reverse this consumption and return stock?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger border-danger border-opacity-25 text-danger hover-bg-danger btn-sm rounded-circle p-1.5" title="Reverse & Delete">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-white-50">
                            <i class="bi bi-box-arrow-right fs-2 d-block mb-3 text-secondary animate-pulse"></i>
                            <span>No material consumption entries logged.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if ($consumptions->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $consumptions->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
