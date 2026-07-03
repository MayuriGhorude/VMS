@extends('admin.layouts.app')

@section('title', 'Vehicle Directory')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Vehicle Registration Directory</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage active fleet registrations, track engine/chassis references, and verify insurance expiries.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.vehicles.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-plus-circle-fill"></i> Register Vehicle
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
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Vehicles</h6>
    <form action="{{ route('admin.vehicles.index') }}" method="GET" class="row g-3">
        <!-- Unified general Search -->
        <div class="col-md-3">
            <label for="search" class="form-label text-white-50 fs-7 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search registration, engine, chassis...">
        </div>

        <!-- Registration Number -->
        <div class="col-md-3">
            <label for="registration_no" class="form-label text-white-50 fs-7 fw-medium">Registration Number</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="registration_no" name="registration_no" value="{{ request('registration_no') }}" placeholder="Filter registration...">
        </div>

        <!-- Customer Owner -->
        <div class="col-md-2">
            <label for="customer_id" class="form-label text-white-50 fs-7 fw-medium">Owner</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="customer_id" name="customer_id">
                <option value="">All Owners</option>
                @foreach($customers as $cust)
                    <option value="{{ $cust->id }}" {{ request('customer_id') == $cust->id ? 'selected' : '' }}>{{ $cust->customer_name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Company / Brand -->
        <div class="col-md-2">
            <label for="car_company_id" class="form-label text-white-50 fs-7 fw-medium">Brand</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="car_company_id" name="car_company_id">
                <option value="">All Brands</option>
                @foreach($companies as $comp)
                    <option value="{{ $comp->id }}" {{ request('car_company_id') == $comp->id ? 'selected' : '' }}>{{ $comp->company_name }}</option>
                @endforeach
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
            <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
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
                    <th class="py-3 ps-2">Registration No</th>
                    <th class="py-3">Owner / Customer</th>
                    <th class="py-3">Brand & Model</th>
                    <th class="py-3">Specs (Fuel / Trans)</th>
                    <th class="py-3">Engine & Chassis No</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($vehicles as $vehicle)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Registration Number -->
                        <td class="py-3 ps-2">
                            <span class="d-block fw-bold text-white fs-6 fw-mono tracking-wide">{{ $vehicle->registration_no }}</span>
                            <small class="text-muted d-block">Reg: {{ \Carbon\Carbon::parse($vehicle->registration_date)->format('M d, Y') }}</small>
                        </td>
                        <!-- Owner -->
                        <td class="py-3">
                            <span class="d-block text-white fw-semibold">{{ $vehicle->customer->customer_name ?? 'N/A' }}</span>
                            <small class="text-muted d-block">{{ $vehicle->customer->mobile_no ?? '' }}</small>
                        </td>
                        <!-- Brand & Model -->
                        <td class="py-3">
                            <span class="d-block text-white fw-medium">{{ $vehicle->company->company_name ?? 'N/A' }}</span>
                            <small class="text-white-50 d-block">{{ $vehicle->model->model_name ?? 'N/A' }} - {{ $vehicle->subModel->sub_model_name ?? '' }}</small>
                        </td>
                        <!-- Specs -->
                        <td class="py-3">
                            <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2 py-0.5 fs-7 mb-1 d-inline-block">{{ $vehicle->fuel_type }}</span>
                            <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2 py-0.5 fs-7 d-inline-block">{{ $vehicle->transmission }}</span>
                        </td>
                        <!-- Technical -->
                        <td class="py-3">
                            <span class="d-block text-white-50 fw-mono fs-7.5">Eng: {{ $vehicle->engine_no }}</span>
                            <span class="d-block text-white-50 fw-mono fs-7.5">Cha: {{ $vehicle->chassis_no }}</span>
                        </td>
                        <!-- Status -->
                        <td class="py-3">
                            <form action="{{ route('admin.vehicles.toggle', $vehicle) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="border-0 bg-transparent p-0" title="Click to toggle status">
                                    <span class="badge {{ $vehicle->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $vehicle->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-2.5 py-1.5 fs-7 cursor-pointer">
                                        {{ $vehicle->status }} <i class="bi bi-arrow-left-right ms-1" style="font-size: 0.65rem;"></i>
                                    </span>
                                </button>
                            </form>
                        </td>
                        <!-- Actions -->
                        <td class="text-end pe-2">
                            <div class="d-flex justify-content-end gap-1">
                                <!-- View -->
                                <a href="{{ route('admin.vehicles.show', $vehicle) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="View Profile">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="Edit Profile">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <!-- Delete Form -->
                                <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this vehicle registration?');" class="d-inline">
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
                            <i class="bi bi-truck-flatbed fs-2 d-block mb-3 text-secondary"></i>
                            <span>No registered vehicles found matching the current search parameters.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if ($vehicles->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $vehicles->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
