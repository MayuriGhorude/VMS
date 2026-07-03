@extends('admin.layouts.app')

@section('title', 'Customer Directory')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Customer Directory</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage customer accounts, verify profiles, and audit individual and corporate client details.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-plus-circle-fill"></i> Add Customer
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
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Customers</h6>
    <form action="{{ route('admin.customers.index') }}" method="GET" class="row g-3">
        <!-- Unified general Search -->
        <div class="col-md-3">
            <label for="search" class="form-label text-white-50 fs-7 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search name, company, city...">
        </div>

        <!-- Customer Name -->
        <div class="col-md-3">
            <label for="customer_name" class="form-label text-white-50 fs-7 fw-medium">Customer Name</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="customer_name" name="customer_name" value="{{ request('customer_name') }}" placeholder="Filter customer name...">
        </div>

        <!-- Company Name -->
        <div class="col-md-2">
            <label for="company_name" class="form-label text-white-50 fs-7 fw-medium">Company Name</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="company_name" name="company_name" value="{{ request('company_name') }}" placeholder="Filter company name...">
        </div>

        <!-- Mobile No -->
        <div class="col-md-2">
            <label for="mobile_no" class="form-label text-white-50 fs-7 fw-medium">Mobile Number</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="mobile_no" name="mobile_no" value="{{ request('mobile_no') }}" placeholder="Filter mobile...">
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
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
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
                    <th class="py-3 ps-2">Customer Name</th>
                    <th class="py-3">Type</th>
                    <th class="py-3">Mobile No</th>
                    <th class="py-3">City & State</th>
                    <th class="py-3">GST No</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($customers as $customer)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Customer Name -->
                        <td class="py-3 ps-2">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3 font-heading fw-bold" style="width: 38px; height: 38px; font-size: 0.9rem;">
                                    {{ strtoupper(substr($customer->customer_name, 0, 2)) }}
                                </div>
                                <div>
                                    <span class="d-block fw-semibold text-white">{{ $customer->customer_name }}</span>
                                    <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                                        @if ($customer->customer_type === 'Corporate')
                                            <i class="bi bi-building me-1"></i> {{ $customer->company_name }}
                                        @else
                                            <i class="bi bi-person me-1"></i> Individual
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </td>
                        <!-- Type -->
                        <td class="py-3 text-white-50">{{ $customer->customer_type }}</td>
                        <!-- Mobile No -->
                        <td class="py-3 text-white-50">{{ $customer->mobile_no }}</td>
                        <!-- City & State -->
                        <td class="py-3 text-white-50">{{ $customer->city }}, {{ $customer->state }}</td>
                        <!-- GST No -->
                        <td class="py-3">
                            <span class="fw-mono text-white-50" style="font-size: 0.8rem;">{{ $customer->gst_no ?: 'N/A' }}</span>
                        </td>
                        <!-- Status -->
                        <td class="py-3">
                            <form action="{{ route('admin.customers.toggle', $customer) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="border-0 bg-transparent p-0" title="Click to toggle status">
                                    <span class="badge {{ $customer->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $customer->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-2.5 py-1.5 fs-7 cursor-pointer">
                                        {{ $customer->status }} <i class="bi bi-arrow-left-right ms-1" style="font-size: 0.65rem;"></i>
                                    </span>
                                </button>
                            </form>
                        </td>
                        <!-- Actions -->
                        <td class="text-end pe-2">
                            <div class="d-flex justify-content-end gap-1">
                                <!-- View -->
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="View Profile">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="Edit Profile">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <!-- Delete Form -->
                                <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this customer?');" class="d-inline">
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
                            <i class="bi bi-person-fill-slash fs-2 d-block mb-3 text-secondary"></i>
                            <span>No customers found matching the current search parameters.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if ($customers->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $customers->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
