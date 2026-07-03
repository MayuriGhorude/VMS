@extends('admin.layouts.app')

@section('title', 'Inward Directory')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Inward Material Directory</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage warehouse material receipts, stock updates, and vendor purchase billing entries.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.inwards.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-plus-circle-fill"></i> Log Inward Receipt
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
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Inwards</h6>
    <form action="{{ route('admin.inwards.index') }}" method="GET" class="row g-3">
        <!-- Unified general Search -->
        <div class="col-md-3">
            <label for="search" class="form-label text-white-50 fs-7 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search inward, bill, vehicle...">
        </div>

        <!-- Inward Number -->
        <div class="col-md-3">
            <label for="inward_no" class="form-label text-white-50 fs-7 fw-medium">Inward Number</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="inward_no" name="inward_no" value="{{ request('inward_no') }}" placeholder="Filter inward no...">
        </div>

        <!-- Vendor -->
        <div class="col-md-2">
            <label for="vendor_id" class="form-label text-white-50 fs-7 fw-medium">Vendor</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="vendor_id" name="vendor_id">
                <option value="">All Vendors</option>
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}" {{ request('vendor_id') == $vendor->id ? 'selected' : '' }}>{{ $vendor->company_name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Purpose -->
        <div class="col-md-2">
            <label for="inward_purpose" class="form-label text-white-50 fs-7 fw-medium">Purpose</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="inward_purpose" name="inward_purpose">
                <option value="">All Purposes</option>
                <option value="Stock" {{ request('inward_purpose') === 'Stock' ? 'selected' : '' }}>Stock</option>
                <option value="Specific" {{ request('inward_purpose') === 'Specific' ? 'selected' : '' }}>Specific</option>
            </select>
        </div>

        <!-- Status -->
        <div class="col-md-2">
            <label for="status" class="form-label text-white-50 fs-7 fw-medium">Status</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="status" name="status">
                <option value="">All Statuses</option>
                <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <!-- Actions -->
        <div class="col-12 d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.inwards.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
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
                    <th class="py-3 ps-2">Inward Receipt No</th>
                    <th class="py-3">Vendor Name</th>
                    <th class="py-3">Purpose</th>
                    <th class="py-3">Bill Details</th>
                    <th class="py-3 text-end">Grand Total</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($inwards as $inward)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Inward Number -->
                        <td class="py-3 ps-2">
                            <span class="d-block fw-bold text-white fs-6 fw-mono tracking-wide">{{ $inward->inward_no }}</span>
                            <small class="text-muted d-block">Log Date: {{ \Carbon\Carbon::parse($inward->inward_date)->format('M d, Y') }}</small>
                        </td>
                        <!-- Vendor -->
                        <td class="py-3">
                            <span class="d-block text-white fw-semibold">{{ $inward->vendor->company_name }}</span>
                            <small class="text-muted d-block">{{ $inward->vendor->vendor_for }}</small>
                        </td>
                        <!-- Purpose -->
                        <td class="py-3">
                            @if ($inward->inward_purpose === 'Specific')
                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-2.5 py-1 fs-7">
                                    Specific ({{ $inward->vehicle->registration_no ?? 'N/A' }})
                                </span>
                            @else
                                <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1 fs-7">
                                    Stock
                                </span>
                            @endif
                        </td>
                        <!-- Bill details -->
                        <td class="py-3 text-white-50">
                            <span class="d-block">No: <strong class="text-white fw-mono fs-7.5">{{ $inward->bill_no }}</strong></span>
                            <small class="text-muted">Date: {{ \Carbon\Carbon::parse($inward->bill_date)->format('M d, Y') }}</small>
                        </td>
                        <!-- Grand Total -->
                        <td class="py-3 text-end fw-bold text-warning fw-mono fs-6">{{ number_format($inward->total_amount, 2) }}</td>
                        <!-- Status -->
                        <td class="py-3">
                            <span class="badge {{ $inward->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $inward->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-2.5 py-1.5 fs-7">
                                {{ $inward->status }}
                            </span>
                        </td>
                        <!-- Actions -->
                        <td class="text-end pe-2">
                            <div class="d-flex justify-content-end gap-1">
                                <!-- View -->
                                <a href="{{ route('admin.inwards.show', $inward) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="View Profile">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('admin.inwards.edit', $inward) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="Edit Profile">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <!-- Delete Form -->
                                <form action="{{ route('admin.inwards.destroy', $inward) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this inward receipt?');" class="d-inline">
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
                        <td colspan="7" class="text-center py-5 text-white-50">
                            <i class="bi bi-file-earmark-medical fs-2 d-block mb-3 text-secondary"></i>
                            <span>No inward receipts found matching the current search parameters.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if ($inwards->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $inwards->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
