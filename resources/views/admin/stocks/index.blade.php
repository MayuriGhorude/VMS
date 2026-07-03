@extends('admin.layouts.app')

@section('title', 'Inventory Stock Status')

@section('content')
<!-- Page Header -->
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Inventory Stock Status</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Real-time asset counts, reservation holds, purchase histories, and valuation metrics.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.stock-adjustments.index') }}" class="btn btn-outline-info border-info text-info hover-bg-info btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-gear-wide-connected"></i> Stock Adjustments
        </a>
        <a href="{{ route('admin.stock-adjustments.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-pencil-square"></i> Stock Adjustment Entry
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
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Stocks</h6>
    <form action="{{ route('admin.stocks.index') }}" method="GET" class="row g-3">
        <!-- Unified General Search -->
        <div class="col-md-3">
            <label for="search" class="form-label text-white-50 fs-7.5 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search code, name...">
        </div>

        <!-- Filter: Brand -->
        <div class="col-md-3">
            <label for="brand" class="form-label text-white-50 fs-7.5 fw-medium">Brand</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="brand" name="brand">
                <option value="">All Brands</option>
                @foreach($brands as $br)
                    <option value="{{ $br }}" {{ request('brand') === $br ? 'selected' : '' }}>{{ $br }}</option>
                @endforeach
            </select>
        </div>

        <!-- Filter: Vendor -->
        <div class="col-md-3">
            <label for="vendor_id" class="form-label text-white-50 fs-7.5 fw-medium">Supplier Vendor</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="vendor_id" name="vendor_id">
                <option value="">All Vendors</option>
                @foreach($vendors as $ven)
                    <option value="{{ $ven->id }}" {{ request('vendor_id') == $ven->id ? 'selected' : '' }}>{{ $ven->company_name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Filter Checkboxes -->
        <div class="col-md-3 d-flex flex-column justify-content-end gap-2" style="min-height: 58px;">
            <div class="form-check">
                <input class="form-check-input bg-dark border-secondary shadow-none" type="checkbox" id="low_stock" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }}>
                <label class="form-check-label text-white-50 small" for="low_stock">
                    Low Stock Alerts Only
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input bg-dark border-secondary shadow-none" type="checkbox" id="out_of_stock" name="out_of_stock" value="1" {{ request('out_of_stock') ? 'checked' : '' }}>
                <label class="form-check-label text-white-50 small" for="out_of_stock">
                    Out of Stock Only
                </label>
            </div>
        </div>

        <!-- Action triggers -->
        <div class="col-12 d-flex justify-content-end gap-2 mt-3">
            <a href="{{ route('admin.stocks.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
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
                    <th class="py-3 ps-2">Item Code</th>
                    <th class="py-3">Item Name</th>
                    <th class="py-3">Brand</th>
                    <th class="py-3 text-end">Current Stock</th>
                    <th class="py-3 text-end">Reserved</th>
                    <th class="py-3 text-end">Available</th>
                    <th class="py-3 text-end">Min Stock</th>
                    <th class="py-3 text-end">Avg Rate</th>
                    <th class="py-3 text-end">Last Rate</th>
                    <th class="py-3 text-end">Asset Value</th>
                    <th class="py-3 text-center">Status</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($items as $row)
                    @php
                        $isLow = $row->current_stock <= $row->minimum_stock;
                        $isOut = $row->current_stock <= 0;
                    @endphp
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Code -->
                        <td class="py-3 ps-2 fw-bold text-white fw-mono tracking-wide">
                            {{ $row->item_code }}
                        </td>
                        <!-- Name -->
                        <td class="py-3 fw-semibold text-white">
                            {{ $row->item_name }}
                        </td>
                        <!-- Brand -->
                        <td class="py-3 text-white-50">
                            {{ $row->brand ?? '-' }}
                        </td>
                        <!-- Current Stock -->
                        <td class="py-3 text-end fw-bold fw-mono">
                            <span class="{{ $isOut ? 'text-danger animate-pulse' : ($isLow ? 'text-warning' : 'text-white') }}">
                                {{ number_format($row->current_stock, 2) }}
                            </span>
                            <small class="text-white-50 ms-0.5" style="font-size: 0.72rem;">{{ $row->unit }}</small>
                        </td>
                        <!-- Reserved -->
                        <td class="py-3 text-end text-info fw-bold fw-mono">
                            {{ $row->reserved_stock > 0 ? number_format($row->reserved_stock, 2) : '-' }}
                        </td>
                        <!-- Available -->
                        <td class="py-3 text-end fw-bold fw-mono text-success">
                            {{ number_format($row->available_stock, 2) }}
                        </td>
                        <!-- Min Stock -->
                        <td class="py-3 text-end text-white-50 fw-mono">
                            {{ number_format($row->minimum_stock, 2) }}
                        </td>
                        <!-- Avg Rate -->
                        <td class="py-3 text-end text-white-50 fw-mono">
                            ₹{{ number_format($row->average_rate, 2) }}
                        </td>
                        <!-- Last Rate -->
                        <td class="py-3 text-end text-white-50 fw-mono">
                            ₹{{ number_format($row->last_rate, 2) }}
                        </td>
                        <!-- Inventory value -->
                        <td class="py-3 text-end fw-bold text-warning fw-mono">
                            ₹{{ number_format($row->inventory_value, 2) }}
                        </td>
                        <!-- Status -->
                        <td class="py-3 text-center">
                            <span class="badge {{ $row->status === 'Active' ? 'bg-success bg-opacity-10 text-success border border-success border-opacity-25' : 'bg-secondary bg-opacity-25 text-white-50 border border-secondary border-opacity-25' }} rounded-pill px-2 py-0.5" style="font-size: 0.72rem;">
                                {{ $row->status }}
                            </span>
                        </td>
                        <!-- Actions -->
                        <td class="text-end pe-2">
                            <div class="d-flex justify-content-end gap-1">
                                <!-- Ledger -->
                                <a href="{{ route('admin.reports.index', ['tab' => 'stock', 'item_id' => $row->id]) }}" class="btn btn-outline-info border-info border-opacity-25 text-info hover-bg-info btn-sm rounded-circle p-1.5" title="View Ledger">
                                    <i class="bi bi-journal-text"></i>
                                </a>
                                <!-- Purchase History -->
                                <a href="{{ route('admin.stocks.purchase-history', $row) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="Purchase History">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                </a>
                                <!-- Consumption History -->
                                <a href="{{ route('admin.stocks.consumption-history', $row) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="Consumption History">
                                    <i class="bi bi-box-arrow-right"></i>
                                </a>
                                <!-- Stock Adjustment link -->
                                <a href="{{ route('admin.stock-adjustments.create', ['item_id' => $row->id]) }}" class="btn btn-outline-warning border-warning border-opacity-25 text-warning hover-bg-warning btn-sm rounded-circle p-1.5" title="Stock Adjustment">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="text-center py-5 text-white-50">
                            <i class="bi bi-boxes fs-2 d-block mb-3 text-secondary animate-pulse"></i>
                            <span>No stock items found matching the search criteria.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if ($items->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $items->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
