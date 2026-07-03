@extends('admin.layouts.app')

@section('title', 'Job Cards Directory')

@section('content')
<!-- Page Header -->
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Job Cards Directory</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage repair orders, labor estimates, customer complaints, and part reservations.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.job-cards.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-plus-circle-fill"></i> Open Job Card
        </a>
    </div>
</div>

<!-- Stats widgets -->
<div class="row g-3 mb-4">
    <!-- Total Job Cards -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">Total Cards</span>
                <h4 class="text-white fw-bold mb-0 fw-mono mt-1">{{ $stats['total'] }}</h4>
            </div>
            <div class="bg-secondary bg-opacity-25 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-card-checklist text-primary fs-5"></i>
            </div>
        </div>
    </div>

    <!-- Open Cards -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">Open Cards</span>
                <h4 class="text-info fw-bold mb-0 fw-mono mt-1">{{ $stats['open'] }}</h4>
            </div>
            <div class="bg-info bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-folder-plus text-info fs-5"></i>
            </div>
        </div>
    </div>

    <!-- Work In Progress -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">In Progress</span>
                <h4 class="text-warning fw-bold mb-0 fw-mono mt-1">{{ $stats['wip'] }}</h4>
            </div>
            <div class="bg-warning bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-clock-history text-warning fs-5"></i>
            </div>
        </div>
    </div>

    <!-- Completed -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">Completed</span>
                <h4 class="text-success fw-bold mb-0 fw-mono mt-1">{{ $stats['completed'] }}</h4>
            </div>
            <div class="bg-success bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-check2-all text-success fs-5"></i>
            </div>
        </div>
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
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Job Cards</h6>
    <form action="{{ route('admin.job-cards.index') }}" method="GET" class="row g-3">
        <!-- Unified General Search -->
        <div class="col-md-3">
            <label for="search" class="form-label text-white-50 fs-7.5 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search card, complaints...">
        </div>

        <!-- Job Card No -->
        <div class="col-md-3">
            <label for="job_card_no" class="form-label text-white-50 fs-7.5 fw-medium">Job Card Number</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="job_card_no" name="job_card_no" value="{{ request('job_card_no') }}" placeholder="Filter card number...">
        </div>

        <!-- Customer -->
        <div class="col-md-3">
            <label for="customer_id" class="form-label text-white-50 fs-7.5 fw-medium">Customer</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="customer_id" name="customer_id">
                <option value="">All Customers</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ request('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->customer_name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Priority -->
        <div class="col-md-3">
            <label for="priority" class="form-label text-white-50 fs-7.5 fw-medium">Priority</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="priority" name="priority">
                <option value="">All Priorities</option>
                <option value="Low" {{ request('priority') === 'Low' ? 'selected' : '' }}>Low</option>
                <option value="Medium" {{ request('priority') === 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="High" {{ request('priority') === 'High' ? 'selected' : '' }}>High</option>
                <option value="Urgent" {{ request('priority') === 'Urgent' ? 'selected' : '' }}>Urgent</option>
            </select>
        </div>

        <!-- Status -->
        <div class="col-md-3">
            <label for="status" class="form-label text-white-50 fs-7.5 fw-medium">Status</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="status" name="status">
                <option value="">All Statuses</option>
                <option value="Open" {{ request('status') === 'Open' ? 'selected' : '' }}>Open</option>
                <option value="Assigned" {{ request('status') === 'Assigned' ? 'selected' : '' }}>Assigned</option>
                <option value="Waiting For Approval" {{ request('status') === 'Waiting For Approval' ? 'selected' : '' }}>Waiting For Approval</option>
                <option value="Waiting For Parts" {{ request('status') === 'Waiting For Parts' ? 'selected' : '' }}>Waiting For Parts</option>
                <option value="Work In Progress" {{ request('status') === 'Work In Progress' ? 'selected' : '' }}>Work In Progress</option>
                <option value="Quality Check" {{ request('status') === 'Quality Check' ? 'selected' : '' }}>Quality Check</option>
                <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>Completed</option>
                <option value="Delivered" {{ request('status') === 'Delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <!-- Actions -->
        <div class="col-md-9 d-flex justify-content-end align-items-end gap-2">
            <a href="{{ route('admin.job-cards.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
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
                    <th class="py-3 ps-2">Job Card No</th>
                    <th class="py-3">Customer</th>
                    <th class="py-3">Vehicle</th>
                    <th class="py-3">Priority</th>
                    <th class="py-3">Service Advisor</th>
                    <th class="py-3">Expected Delivery</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end">Est. Total</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($jobCards as $row)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Code -->
                        <td class="py-3 ps-2 fw-bold text-white fw-mono tracking-wide">
                            {{ $row->job_card_no }}
                        </td>
                        <!-- Customer -->
                        <td class="py-3 fw-semibold text-white">
                            {{ $row->customer->customer_name }}
                        </td>
                        <!-- Vehicle -->
                        <td class="py-3 text-white-50 fw-mono">
                            {{ $row->vehicle->registration_no }}
                        </td>
                        <!-- Priority -->
                        <td class="py-3">
                            @php
                                $priorityColors = [
                                    'Low' => 'bg-secondary text-white-50',
                                    'Medium' => 'bg-info text-info border-info',
                                    'High' => 'bg-warning text-warning border-warning',
                                    'Urgent' => 'bg-danger text-danger border-danger'
                                ];
                            @endphp
                            <span class="badge {{ $priorityColors[$row->priority] ?? 'bg-secondary' }} bg-opacity-10 border border-opacity-25 rounded-pill px-2.5 py-1" style="font-size: 0.75rem;">
                                {{ $row->priority }}
                            </span>
                        </td>
                        <!-- Advisor -->
                        <td class="py-3 text-white-50">
                            {{ $row->serviceAdvisor->advisor_name }}
                        </td>
                        <!-- Expected Delivery -->
                        <td class="py-3 text-white-50 fs-8">
                            {{ \Carbon\Carbon::parse($row->expected_delivery_date)->format('M d, Y h:i A') }}
                        </td>
                        <!-- Status Dropdown -->
                        <td class="py-3">
                            @php
                                $badgeClasses = [
                                    'Draft' => 'bg-secondary text-white border-secondary',
                                    'Open' => 'bg-info text-info border-info',
                                    'Assigned' => 'bg-secondary text-white border-secondary',
                                    'Work In Progress' => 'bg-primary text-primary border-primary',
                                    'Waiting For Approval' => 'bg-warning text-warning border-warning',
                                    'Approved' => 'bg-success text-success border-success',
                                    'Completed' => 'bg-success text-success border-success',
                                    'Cancelled' => 'bg-danger text-danger border-danger'
                                ];
                                $statuses = ['Draft', 'Open', 'Assigned', 'Work In Progress', 'Waiting For Approval', 'Approved', 'Completed', 'Cancelled'];
                            @endphp
                            <div class="dropdown">
                                <button class="btn btn-xs dropdown-toggle no-caret badge {{ $badgeClasses[$row->status] ?? 'bg-secondary' }} bg-opacity-10 border border-opacity-25 rounded-pill px-2.5 py-1 text-uppercase fw-semibold align-middle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.72rem;">
                                    {{ $row->status }} <i class="bi bi-chevron-down ms-1" style="font-size: 0.6rem;"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-dark border-secondary border-opacity-50 py-1 shadow-lg" style="font-size: 0.8rem; min-width: 150px;">
                                    @foreach($statuses as $st)
                                        <li>
                                            <a class="dropdown-item status-dropdown-item py-1 {{ $row->status === $st ? 'active bg-primary text-white' : '' }}" href="#" data-id="{{ $row->id }}" data-status="{{ $st }}" data-url="{{ route('admin.job-cards.status-update', $row->id) }}" data-name="Job Card">
                                                {{ $st }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </td>
                        <!-- Est Total -->
                        <td class="py-3 text-end fw-bold text-warning fw-mono">
                            {{ number_format($row->grand_total, 2) }}
                        </td>
                        <!-- Actions -->
                        <td class="text-end pe-2">
                            <div class="d-flex justify-content-end gap-1">
                                <!-- Print -->
                                <a href="{{ route('admin.job-cards.print', $row) }}" target="_blank" class="btn btn-outline-info border-info border-opacity-25 text-info hover-bg-info btn-sm rounded-circle p-1.5" title="Print Layout">
                                    <i class="bi bi-printer-fill"></i>
                                </a>
                                <!-- View -->
                                <a href="{{ route('admin.job-cards.show', $row) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="View Profile">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('admin.job-cards.edit', $row) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="Edit Profile">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <!-- Delete Form -->
                                <form action="{{ route('admin.job-cards.destroy', $row) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this job card?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger border-danger border-opacity-25 text-danger hover-bg-danger btn-sm rounded-circle p-1.5" title="Soft Delete">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-white-50">
                            <i class="bi bi-card-checklist fs-2 d-block mb-3 text-secondary animate-pulse"></i>
                            <span>No job cards found matching the search criteria.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if ($jobCards->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $jobCards->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
