@extends('admin.layouts.app')

@section('title', 'Stock Adjustments')

@section('content')
<!-- Page Header -->
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Stock Adjustments Log</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Directory of stock corrections, additions, and deductions logged under ERP inventory protocols.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.stocks.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Stock Status
        </a>
        <a href="{{ route('admin.stock-adjustments.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-plus-circle-fill"></i> New Stock Correction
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

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show bg-danger bg-opacity-10 border-danger border-opacity-25 text-danger rounded-3 mb-4 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Search & Filters Container -->
<div class="glass-card p-4 mb-4">
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Corrections</h6>
    <form action="{{ route('admin.stock-adjustments.index') }}" method="GET" class="row g-3">
        <!-- Unified General Search -->
        <div class="col-md-4">
            <label for="search" class="form-label text-white-50 fs-7.5 fw-medium">Search Keyword</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search adjustment no, item name, code...">
        </div>

        <!-- Filter: Reason -->
        <div class="col-md-3">
            <label for="reason" class="form-label text-white-50 fs-7.5 fw-medium">Reason Code</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="reason" name="reason">
                <option value="">All Reasons</option>
                <option value="Damage" {{ request('reason') === 'Damage' ? 'selected' : '' }}>Damage</option>
                <option value="Lost" {{ request('reason') === 'Lost' ? 'selected' : '' }}>Lost</option>
                <option value="Physical Count" {{ request('reason') === 'Physical Count' ? 'selected' : '' }}>Physical Count</option>
                <option value="Expired" {{ request('reason') === 'Expired' ? 'selected' : '' }}>Expired</option>
                <option value="Other" {{ request('reason') === 'Other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <!-- Filter: Type -->
        <div class="col-md-3">
            <label for="adjustment_type" class="form-label text-white-50 fs-7.5 fw-medium">Adjustment Type</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="adjustment_type" name="adjustment_type">
                <option value="">All Types</option>
                <option value="Increase" {{ request('adjustment_type') === 'Increase' ? 'selected' : '' }}>Increase</option>
                <option value="Decrease" {{ request('adjustment_type') === 'Decrease' ? 'selected' : '' }}>Decrease</option>
            </select>
        </div>

        <!-- Actions -->
        <div class="col-md-2 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill w-100 py-2 d-flex align-items-center justify-content-center gap-2" style="background: var(--primary-gradient); border: none; height: 38px;">
                <i class="bi bi-search"></i> Filter
            </button>
            <a href="{{ route('admin.stock-adjustments.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill py-2 px-3 d-flex align-items-center justify-content-center" style="height: 38px;">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Table Data Container -->
<div class="glass-card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                    <th class="py-3 ps-2">Adjustment No</th>
                    <th class="py-3">Correction Date</th>
                    <th class="py-3">Item Description</th>
                    <th class="py-3">Adjustment Type</th>
                    <th class="py-3 text-end">Quantity Adjusted</th>
                    <th class="py-3 text-end">Value Rate</th>
                    <th class="py-3">Reason Code</th>
                    <th class="py-3">Narrative Remarks</th>
                    <th class="py-3">Authorized By</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($adjustments as $row)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Code -->
                        <td class="py-3 ps-2 fw-bold text-white fw-mono tracking-wide">
                            {{ $row->adjustment_no }}
                        </td>
                        <!-- Date -->
                        <td class="py-3 text-white-50">
                            {{ \Carbon\Carbon::parse($row->adjustment_date)->format('M d, Y') }}
                        </td>
                        <!-- Item -->
                        <td class="py-3">
                            <span class="text-white fw-semibold d-block">{{ $row->item->item_name }}</span>
                            <small class="text-white-50 fw-mono fs-8">Code: {{ $row->item->item_code }}</small>
                        </td>
                        <!-- Adjustment Type -->
                        <td class="py-3">
                            <span class="badge {{ $row->adjustment_type === 'Increase' ? 'bg-success bg-opacity-10 text-success border-success' : 'bg-danger bg-opacity-10 text-danger border-danger' }} border border-opacity-25 rounded-pill px-2.5 py-1">
                                {{ $row->adjustment_type }}
                            </span>
                        </td>
                        <!-- Quantity Adjusted -->
                        <td class="py-3 text-end fw-bold fw-mono">
                            {{ number_format($row->quantity, 2) }} {{ $row->item->unit }}
                        </td>
                        <!-- Value Rate -->
                        <td class="py-3 text-end fw-mono text-white-50">
                            {{ $row->rate > 0 ? '₹' . number_format($row->rate, 2) : '-' }}
                        </td>
                        <!-- Reason Code -->
                        <td class="py-3 fw-semibold text-white-50">
                            {{ $row->reason }}
                        </td>
                        <!-- Remarks -->
                        <td class="py-3 text-white-50 small truncate-text" style="max-width: 180px;" title="{{ $row->remarks }}">
                            {{ $row->remarks ?? '-' }}
                        </td>
                        <!-- Creator -->
                        <td class="py-3 text-white-50">
                            {{ $row->creator->name ?? 'System' }}
                        </td>
                        <!-- Actions -->
                        <td class="text-end pe-2">
                            <!-- Reverse Action Button -->
                            <form action="{{ route('admin.stock-adjustments.destroy', $row) }}" method="POST" onsubmit="return confirm('WARNING: Reversing this adjustment will restore or deduct inventory counts. Increase batches will be deleted if not yet consumed. Do you want to proceed?');" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger border-danger border-opacity-25 text-danger hover-bg-danger btn-sm rounded-pill px-3 py-1.5 d-flex align-items-center gap-1">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reverse
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-white-50">
                            <i class="bi bi-gear-wide-connected fs-2 d-block mb-3 text-secondary animate-pulse"></i>
                            <span>No stock correction entries found.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if ($adjustments->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $adjustments->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
