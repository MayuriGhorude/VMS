@extends('admin.layouts.app')

@section('title', 'Quotations Directory')

@section('content')
<!-- Page Header -->
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Quotations Directory</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage customer estimations, print invoices, log accepted quotes, and dispatch mailable PDFs.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.quotations.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-plus-circle-fill"></i> New Quotation
        </a>
    </div>
</div>

<!-- Stats widgets -->
<div class="row g-3 mb-4">
    <!-- Total Quotations -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">Total Quotes</span>
                <h4 class="text-white fw-bold mb-0 fw-mono mt-1">{{ $stats['total'] }}</h4>
            </div>
            <div class="bg-secondary bg-opacity-25 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-chat-square-quote text-primary fs-5"></i>
            </div>
        </div>
    </div>

    <!-- Pending Approval -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">Pending Approval</span>
                <h4 class="text-warning fw-bold mb-0 fw-mono mt-1">{{ $stats['pending'] }}</h4>
            </div>
            <div class="bg-warning bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-hourglass-split text-warning fs-5"></i>
            </div>
        </div>
    </div>

    <!-- Approved -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">Approved</span>
                <h4 class="text-success fw-bold mb-0 fw-mono mt-1">{{ $stats['approved'] }}</h4>
            </div>
            <div class="bg-success bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-hand-thumbs-up-fill text-success fs-5"></i>
            </div>
        </div>
    </div>

    <!-- Rejected -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">Rejected</span>
                <h4 class="text-danger fw-bold mb-0 fw-mono mt-1">{{ $stats['rejected'] }}</h4>
            </div>
            <div class="bg-danger bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-hand-thumbs-down-fill text-danger fs-5"></i>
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
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Quotations</h6>
    <form action="{{ route('admin.quotations.index') }}" method="GET" class="row g-3">
        <!-- Unified General Search -->
        <div class="col-md-3">
            <label for="search" class="form-label text-white-50 fs-7.5 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search quote no, complaints...">
        </div>

        <!-- Quotation No -->
        <div class="col-md-3">
            <label for="quotation_no" class="form-label text-white-50 fs-7.5 fw-medium">Quotation Number</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="quotation_no" name="quotation_no" value="{{ request('quotation_no') }}" placeholder="Filter quotation number...">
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

        <!-- Status -->
        <div class="col-md-3">
            <label for="status" class="form-label text-white-50 fs-7.5 fw-medium">Status</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="status" name="status">
                <option value="">All Statuses</option>
                <option value="Draft" {{ request('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                <option value="Pending Approval" {{ request('status') === 'Pending Approval' ? 'selected' : '' }}>Pending Approval</option>
                <option value="Approved" {{ request('status') === 'Approved' ? 'selected' : '' }}>Approved</option>
                <option value="Rejected" {{ request('status') === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="Converted to Invoice" {{ request('status') === 'Converted to Invoice' ? 'selected' : '' }}>Converted to Invoice</option>
            </select>
        </div>

        <!-- Actions -->
        <div class="col-12 d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.quotations.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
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
                    <th class="py-3 ps-2">Quotation No</th>
                    <th class="py-3">Customer</th>
                    <th class="py-3">Vehicle</th>
                    <th class="py-3">Date</th>
                    <th class="py-3">Valid Until</th>
                    <th class="py-3">Linked Job Card</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end">Est. Total</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($quotations as $row)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Code -->
                        <td class="py-3 ps-2 fw-bold text-white fw-mono tracking-wide">
                            {{ $row->quotation_no }}
                        </td>
                        <!-- Customer -->
                        <td class="py-3 fw-semibold text-white">
                            {{ $row->customer->customer_name }}
                        </td>
                        <!-- Vehicle -->
                        <td class="py-3 text-white-50 fw-mono">
                            {{ $row->vehicle->registration_no }}
                        </td>
                        <!-- Date -->
                        <td class="py-3 text-white-50">
                            {{ \Carbon\Carbon::parse($row->quotation_date)->format('M d, Y') }}
                        </td>
                        <!-- Valid Until -->
                        <td class="py-3 text-white-50">
                            {{ \Carbon\Carbon::parse($row->valid_until)->format('M d, Y') }}
                        </td>
                        <!-- Linked Job Card -->
                        <td class="py-3 text-white-50 fw-mono">
                            @if($row->job_card_id)
                                <a href="{{ route('admin.job-cards.show', $row->job_card_id) }}" class="text-info text-decoration-none fw-semibold">{{ $row->jobCard->job_card_no }}</a>
                            @else
                                <span class="text-muted">Direct</span>
                            @endif
                        </td>
                        <!-- Status Dropdown -->
                        <td class="py-3">
                            @php
                                $badgeClasses = [
                                    'Draft' => 'bg-secondary text-white border-secondary',
                                    'Pending Approval' => 'bg-warning text-warning border-warning',
                                    'Approved' => 'bg-success text-success border-success',
                                    'Rejected' => 'bg-danger text-danger border-danger',
                                    'Converted to Invoice' => 'bg-info text-info border-info'
                                ];
                                $statuses = ['Draft', 'Pending Approval', 'Approved', 'Rejected', 'Converted to Invoice'];
                            @endphp
                            <div class="dropdown">
                                <button class="btn btn-xs dropdown-toggle no-caret badge {{ $badgeClasses[$row->status] ?? 'bg-secondary' }} bg-opacity-10 border border-opacity-25 rounded-pill px-2.5 py-1 text-uppercase fw-semibold align-middle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.72rem;">
                                    {{ $row->status }} <i class="bi bi-chevron-down ms-1" style="font-size: 0.6rem;"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-dark border-secondary border-opacity-50 py-1 shadow-lg" style="font-size: 0.8rem; min-width: 170px;">
                                    @foreach($statuses as $st)
                                        <li>
                                            <a class="dropdown-item status-dropdown-item py-1 {{ $row->status === $st ? 'active bg-primary text-white' : '' }}" href="#" data-id="{{ $row->id }}" data-status="{{ $st }}" data-url="{{ route('admin.quotations.status-update', $row->id) }}" data-name="Quotation">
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
                                <a href="{{ route('admin.quotations.print', $row) }}" target="_blank" class="btn btn-outline-info border-info border-opacity-25 text-info hover-bg-info btn-sm rounded-circle p-1.5" title="Print Layout">
                                    <i class="bi bi-printer-fill"></i>
                                </a>
                                <!-- View -->
                                <a href="{{ route('admin.quotations.show', $row) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="View Profile">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('admin.quotations.edit', $row) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="Edit Profile">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <!-- Delete Form -->
                                <form action="{{ route('admin.quotations.destroy', $row) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this quotation?');" class="d-inline">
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
                            <i class="bi bi-chat-square-quote fs-2 d-block mb-3 text-secondary animate-pulse"></i>
                            <span>No quotations found matching the search criteria.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if ($quotations->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $quotations->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
