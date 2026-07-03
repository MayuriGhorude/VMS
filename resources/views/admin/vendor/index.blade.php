@extends('admin.layouts.app')

@section('title', 'Vendor Directory')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Vendor Directory</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage active suppliers, contractors, service providers, and business partnership profile cards.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.vendors.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-plus-circle-fill"></i> Add Vendor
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
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Vendors</h6>
    <form action="{{ route('admin.vendors.index') }}" method="GET" class="row g-3">
        <!-- Unified general Search -->
        <div class="col-md-3">
            <label for="search" class="form-label text-white-50 fs-7 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search company, contact...">
        </div>

        <!-- Company Name -->
        <div class="col-md-3">
            <label for="company_name" class="form-label text-white-50 fs-7 fw-medium">Company Name</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="company_name" name="company_name" value="{{ request('company_name') }}" placeholder="Filter company name...">
        </div>

        <!-- Vendor For -->
        <div class="col-md-2">
            <label for="vendor_for" class="form-label text-white-50 fs-7 fw-medium">Vendor Category</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="vendor_for" name="vendor_for" value="{{ request('vendor_for') }}" placeholder="Filter category...">
        </div>

        <!-- Contact No -->
        <div class="col-md-2">
            <label for="contact_no" class="form-label text-white-50 fs-7 fw-medium">Contact Number</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="contact_no" name="contact_no" value="{{ request('contact_no') }}" placeholder="Filter contact...">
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
            <a href="{{ route('admin.vendors.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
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
                    <th class="py-3 ps-2">Company Name</th>
                    <th class="py-3">Category</th>
                    <th class="py-3">Contact No</th>
                    <th class="py-3">GST No</th>
                    <th class="py-3">POC Details</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($vendors as $vendor)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Company Name -->
                        <td class="py-3 ps-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3 font-heading fw-bold" style="width: 38px; height: 38px; font-size: 0.9rem;">
                                    {{ strtoupper(substr($vendor->company_name, 0, 2)) }}
                                </div>
                                <div>
                                    <span class="d-block fw-semibold text-white">{{ $vendor->company_name }}</span>
                                    <small class="text-muted d-block text-truncate" style="max-width: 250px;">{{ $vendor->email ?: 'No Email Registered' }}</small>
                                </div>
                            </div>
                        </td>
                        <!-- Category -->
                        <td class="py-3 text-white-50">{{ $vendor->vendor_for }}</td>
                        <!-- Contact No -->
                        <td class="py-3 text-white-50">{{ $vendor->contact_no }}</td>
                        <!-- GST No -->
                        <td class="py-3">
                            <span class="fw-mono text-white-50" style="font-size: 0.8rem;">{{ $vendor->gst_no ?: 'N/A' }}</span>
                        </td>
                        <!-- POC -->
                        <td class="py-3">
                            @if($vendor->person_name)
                                <span class="d-block text-white fw-medium">{{ $vendor->person_name }}</span>
                                <small class="text-muted text-truncate d-block">{{ $vendor->point_of_contact ?: 'Contact Person' }}</small>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <!-- Status -->
                        <td class="py-3">
                            <form action="{{ route('admin.vendors.toggle', $vendor) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="border-0 bg-transparent p-0" title="Click to toggle status">
                                    <span class="badge {{ $vendor->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $vendor->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-2.5 py-1.5 fs-7 cursor-pointer">
                                        {{ $vendor->status }} <i class="bi bi-arrow-left-right ms-1" style="font-size: 0.65rem;"></i>
                                    </span>
                                </button>
                            </form>
                        </td>
                        <!-- Actions -->
                        <td class="text-end pe-2">
                            <div class="d-flex justify-content-end gap-1">
                                <!-- View -->
                                <a href="{{ route('admin.vendors.show', $vendor) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="View Profile">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('admin.vendors.edit', $vendor) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="Edit Profile">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <!-- Delete Form -->
                                <form action="{{ route('admin.vendors.destroy', $vendor) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this vendor?');" class="d-inline">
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
                            <i class="bi bi-building-fill-dash fs-2 d-block mb-3 text-secondary"></i>
                            <span>No vendors found matching the current search parameters.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if ($vendors->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $vendors->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
