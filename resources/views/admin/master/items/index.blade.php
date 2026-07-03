@extends('admin.layouts.app')

@section('title', 'Item Master Directory')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Item Master</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage company inventory items, material categories, and billable service descriptions.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.master.items.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-plus-circle-fill"></i> Add Item
        </a>
    </div>
</div>

<!-- Flash success message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show bg-success bg-opacity-10 border-success border-opacity-25 text-success rounded-3 mb-4 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Search & Filters Container -->
<div class="glass-card p-4 mb-4">
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Records</h6>
    <form action="{{ route('admin.master.items.index') }}" method="GET" class="row g-3">
        <!-- Unified general Search -->
        <div class="col-md-3">
            <label for="search" class="form-label text-white-50 fs-7 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search name, code, brand...">
        </div>

        <!-- Name -->
        <div class="col-md-3">
            <label for="item_name" class="form-label text-white-50 fs-7 fw-medium">Item Name</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="item_name" name="item_name" value="{{ request('item_name') }}" placeholder="Filter name...">
        </div>

        <!-- Code -->
        <div class="col-md-2">
            <label for="item_code" class="form-label text-white-50 fs-7 fw-medium">Item Code</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="item_code" name="item_code" value="{{ request('item_code') }}" placeholder="Filter code...">
        </div>

        <!-- Brand -->
        <div class="col-md-2">
            <label for="brand" class="form-label text-white-50 fs-7 fw-medium">Brand</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="brand" name="brand" value="{{ request('brand') }}" placeholder="Filter brand...">
        </div>

        <!-- Type -->
        <div class="col-md-2">
            <label for="type" class="form-label text-white-50 fs-7 fw-medium">Type</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="type" name="type">
                <option value="">All Types</option>
                <option value="Material" {{ request('type') === 'Material' ? 'selected' : '' }}>Material</option>
                <option value="Service" {{ request('type') === 'Service' ? 'selected' : '' }}>Service</option>
            </select>
        </div>

        <!-- Action buttons -->
        <div class="col-12 d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.master.items.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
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
                    <th class="py-3">Type</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($items as $item)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Code -->
                        <td class="py-3 ps-2">
                            <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1 fw-semibold">{{ $item->item_code }}</span>
                        </td>
                        <!-- Name -->
                        <td class="py-3">
                            <span class="d-block fw-semibold text-white">{{ $item->item_name }}</span>
                            <small class="text-muted d-block text-truncate" style="max-width: 250px;">{{ $item->description ?: 'No description' }}</small>
                        </td>
                        <!-- Brand -->
                        <td class="py-3 text-white-50">{{ $item->brand }}</td>
                        <!-- Type -->
                        <td class="py-3">
                            @if ($item->type === 'Material')
                                <span class="text-info"><i class="bi bi-box-seam me-1"></i> Material</span>
                            @else
                                <span class="text-warning"><i class="bi bi-gear-wide-connected me-1"></i> Service</span>
                            @endif
                        </td>
                        <!-- Status -->
                        <td class="py-3">
                            <form action="{{ route('admin.master.items.toggle', $item) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="border-0 bg-transparent p-0" title="Click to toggle status">
                                    <span class="badge {{ $item->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $item->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-2.5 py-1.5 fs-7 cursor-pointer">
                                        {{ $item->status }} <i class="bi bi-arrow-left-right ms-1" style="font-size: 0.65rem;"></i>
                                    </span>
                                </button>
                            </form>
                        </td>
                        <!-- Actions -->
                        <td class="text-end pe-2">
                            <div class="d-flex justify-content-end gap-1">
                                <!-- View -->
                                <a href="{{ route('admin.master.items.show', $item) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="View Details">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('admin.master.items.edit', $item) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="Edit Item">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <!-- Delete Form -->
                                <form action="{{ route('admin.master.items.destroy', $item) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this item?');" class="d-inline">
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
                        <td colspan="6" class="text-center py-5 text-white-50">
                            <i class="bi bi-archive-fill fs-2 d-block mb-3 text-secondary"></i>
                            <span>No items found matching the current search parameters.</span>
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
