@extends('admin.layouts.app')

@section('title', 'GST Invoices Directory')

@section('content')
<!-- Page Header -->
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">GST Invoices Directory</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage tax billing, track payments, download printable invoices, and review GST statements.</p>
    </div>
</div>

<!-- Stats widgets -->
<div class="row g-3 mb-4">
    <!-- Total Invoices -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">Total Invoices</span>
                <h4 class="text-white fw-bold mb-0 fw-mono mt-1">{{ $stats['total'] }}</h4>
            </div>
            <div class="bg-secondary bg-opacity-25 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-file-earmark-ruled text-primary fs-5"></i>
            </div>
        </div>
    </div>

    <!-- Revenue -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">Total Revenue</span>
                <h4 class="text-success fw-bold mb-0 fw-mono mt-1">₹{{ number_format($stats['revenue'], 2) }}</h4>
            </div>
            <div class="bg-success bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-currency-rupee text-success fs-5"></i>
            </div>
        </div>
    </div>

    <!-- Paid Invoices -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">Paid Invoices</span>
                <h4 class="text-info fw-bold mb-0 fw-mono mt-1">{{ $stats['paid'] }}</h4>
            </div>
            <div class="bg-info bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-check-circle-fill text-info fs-5"></i>
            </div>
        </div>
    </div>

    <!-- Unpaid Invoices -->
    <div class="col-6 col-md-3">
        <div class="glass-card p-3 d-flex align-items-center justify-content-between">
            <div>
                <span class="text-white-50 fs-7.5 d-block text-uppercase">Unpaid Invoices</span>
                <h4 class="text-danger fw-bold mb-0 fw-mono mt-1">{{ $stats['unpaid'] }}</h4>
            </div>
            <div class="bg-danger bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="bi bi-exclamation-circle-fill text-danger fs-5"></i>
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
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Invoices</h6>
    <form action="{{ route('admin.invoices.index') }}" method="GET" class="row g-3">
        <!-- Unified General Search -->
        <div class="col-md-4">
            <label for="search" class="form-label text-white-50 fs-7.5 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search invoice, customer...">
        </div>

        <!-- Invoice No -->
        <div class="col-md-4">
            <label for="invoice_no" class="form-label text-white-50 fs-7.5 fw-medium">Invoice Number</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="invoice_no" name="invoice_no" value="{{ request('invoice_no') }}" placeholder="Filter invoice number...">
        </div>

        <!-- Payment Status -->
        <div class="col-md-4">
            <label for="payment_status" class="form-label text-white-50 fs-7.5 fw-medium">Payment Status</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="payment_status" name="payment_status">
                <option value="">All Statuses</option>
                <option value="Paid" {{ request('payment_status') === 'Paid' ? 'selected' : '' }}>Paid</option>
                <option value="Unpaid" {{ request('payment_status') === 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="Partially Paid" {{ request('payment_status') === 'Partially Paid' ? 'selected' : '' }}>Partially Paid</option>
            </select>
        </div>

        <!-- Actions -->
        <div class="col-12 d-flex justify-content-end gap-2 mt-3">
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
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
                    <th class="py-3 ps-2">Invoice No</th>
                    <th class="py-3">Invoice Date</th>
                    <th class="py-3">Job Card No</th>
                    <th class="py-3">Customer</th>
                    <th class="py-3">Vehicle</th>
                    <th class="py-3">Payment Mode</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end">Grand Total</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($invoices as $row)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Code -->
                        <td class="py-3 ps-2 fw-bold text-white fw-mono tracking-wide">
                            {{ $row->invoice_no }}
                        </td>
                        <!-- Date -->
                        <td class="py-3 text-white-50">
                            {{ \Carbon\Carbon::parse($row->invoice_date)->format('M d, Y') }}
                        </td>
                        <!-- Job Card -->
                        <td class="py-3 fw-semibold text-white fw-mono">
                            <a href="{{ route('admin.job-cards.show', $row->job_card_id) }}" class="text-info text-decoration-none fw-semibold">
                                {{ $row->jobCard->job_card_no }}
                            </a>
                        </td>
                        <!-- Customer -->
                        <td class="py-3 text-white">
                            {{ $row->customer->customer_name }}
                        </td>
                        <!-- Vehicle -->
                        <td class="py-3 text-white-50 fw-mono">
                            {{ $row->vehicle->registration_no }}
                        </td>
                        <!-- Payment Mode -->
                        <td class="py-3 text-white-50">
                            {{ $row->payment_mode }}
                        </td>
                        <!-- Payment & Invoice Status Dropdown -->
                        <td class="py-3">
                            @php
                                $statusColors = [
                                    'Paid' => 'bg-success text-success border-success',
                                    'Unpaid' => 'bg-danger text-danger border-danger',
                                    'Partially Paid' => 'bg-warning text-warning border-warning'
                                ];
                                $invStatusColors = [
                                    'Draft' => 'bg-secondary text-white border-secondary',
                                    'Generated' => 'bg-info text-info border-info',
                                    'Paid' => 'bg-success text-success border-success',
                                    'Cancelled' => 'bg-danger text-danger border-danger'
                                ];
                                $statuses = ['Draft', 'Generated', 'Paid', 'Cancelled'];
                            @endphp
                            <div class="d-flex flex-column gap-1">
                                <span class="badge {{ $statusColors[$row->payment_status] ?? 'bg-secondary' }} bg-opacity-10 border border-opacity-25 rounded-pill px-2.5 py-0.5 text-center" style="font-size: 0.72rem; width: fit-content;">
                                    Pay: {{ $row->payment_status }}
                                </span>
                                
                                <div class="dropdown">
                                    <button class="btn btn-xs dropdown-toggle no-caret badge {{ $invStatusColors[$row->status] ?? 'bg-secondary' }} bg-opacity-10 border border-opacity-25 rounded-pill px-2 py-0.5 text-uppercase fw-semibold align-middle text-start" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.72rem; width: fit-content;">
                                        Inv: {{ $row->status ?? 'Generated' }} <i class="bi bi-chevron-down ms-0.5" style="font-size: 0.55rem;"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-dark border-secondary border-opacity-50 py-1 shadow-lg" style="font-size: 0.8rem; min-width: 140px;">
                                        @foreach($statuses as $st)
                                            <li>
                                                <a class="dropdown-item status-dropdown-item py-1 {{ ($row->status ?? 'Generated') === $st ? 'active bg-primary text-white' : '' }}" href="#" data-id="{{ $row->id }}" data-status="{{ $st }}" data-url="{{ route('admin.invoices.status-update', $row->id) }}" data-name="Invoice">
                                                    {{ $st }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </td>
                        <!-- Total -->
                        <td class="py-3 text-end fw-bold text-success fw-mono">
                            ₹{{ number_format($row->grand_total, 2) }}
                        </td>
                        <!-- Actions -->
                        <td class="text-end pe-2">
                            <div class="d-flex justify-content-end gap-1">
                                <!-- Print -->
                                <a href="{{ route('admin.invoices.print', $row) }}" target="_blank" class="btn btn-outline-success border-success border-opacity-25 text-success hover-bg-success btn-sm rounded-circle p-1.5" title="Print Layout">
                                    <i class="bi bi-printer-fill"></i>
                                </a>
                                <!-- View -->
                                <a href="{{ route('admin.invoices.show', $row) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="View Profile">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <!-- Delete -->
                                <form action="{{ route('admin.invoices.destroy', $row) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this invoice?');" class="d-inline">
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
                            <i class="bi bi-file-earmark-ruled fs-2 d-block mb-3 text-secondary animate-pulse"></i>
                            <span>No GST tax invoices logged.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if ($invoices->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $invoices->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
