@extends('admin.layouts.app')

@section('title', 'Technician Directory')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Technicians Directory</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage workshop workforce, contact details, experience levels, and mechanical/electrical specializations.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.master.technicians.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-plus-circle-fill"></i> Register Technician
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
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Filter & Search Technicians</h6>
    <form action="{{ route('admin.master.technicians.index') }}" method="GET" class="row g-3">
        <!-- Unified General Search -->
        <div class="col-md-3">
            <label for="search" class="form-label text-white-50 fs-7 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search code, name, city...">
        </div>

        <!-- Employee Code -->
        <div class="col-md-3">
            <label for="employee_code" class="form-label text-white-50 fs-7 fw-medium">Employee Code</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="employee_code" name="employee_code" value="{{ request('employee_code') }}" placeholder="Filter code...">
        </div>

        <!-- Specialization -->
        <div class="col-md-3">
            <label for="specialization" class="form-label text-white-50 fs-7 fw-medium">Specialization</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="specialization" name="specialization">
                <option value="">All Specializations</option>
                @foreach($specializations as $spec)
                    <option value="{{ $spec }}" {{ request('specialization') === $spec ? 'selected' : '' }}>{{ $spec }}</option>
                @endforeach
            </select>
        </div>

        <!-- Status -->
        <div class="col-md-3">
            <label for="status" class="form-label text-white-50 fs-7 fw-medium">Status</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="status" name="status">
                <option value="">All Statuses</option>
                <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <!-- Actions -->
        <div class="col-12 d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.master.technicians.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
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
                    <th class="py-3 ps-2">Employee Code</th>
                    <th class="py-3">Employee Name</th>
                    <th class="py-3">Mobile No</th>
                    <th class="py-3">Specialization</th>
                    <th class="py-3 text-center">Experience</th>
                    <th class="py-3">Joining Date</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($technicians as $row)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <!-- Code -->
                        <td class="py-3 ps-2 fw-bold text-white fw-mono tracking-wide">
                            {{ $row->employee_code }}
                        </td>
                        <!-- Name -->
                        <td class="py-3 fw-semibold text-white">
                            {{ $row->employee_name }}
                        </td>
                        <!-- Mobile -->
                        <td class="py-3 text-white-50 fw-mono">
                            {{ $row->mobile_no }}
                        </td>
                        <!-- Specialization -->
                        <td class="py-3 text-white-50">
                            {{ $row->specialization }}
                        </td>
                        <!-- Experience -->
                        <td class="py-3 text-center text-white-50 fw-semibold">
                            {{ $row->experience_years }} Years
                        </td>
                        <!-- Joining Date -->
                        <td class="py-3 text-white-50">
                            {{ \Carbon\Carbon::parse($row->joining_date)->format('M d, Y') }}
                        </td>
                        <!-- Status Toggle Switch -->
                        <td class="py-3">
                            <form action="{{ route('admin.master.technicians.toggle', $row) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input bg-dark border-secondary cursor-pointer" type="checkbox" role="switch" 
                                           id="switch_{{ $row->id }}" 
                                           {{ $row->status === 'Active' ? 'checked' : '' }} 
                                           onchange="this.form.submit()">
                                    <label class="form-check-label text-white-50 fs-7.5 ms-1 cursor-pointer" for="switch_{{ $row->id }}">
                                        {{ $row->status }}
                                    </label>
                                </div>
                            </form>
                        </td>
                        <!-- Actions -->
                        <td class="text-end pe-2">
                            <div class="d-flex justify-content-end gap-1">
                                <!-- View -->
                                <a href="{{ route('admin.master.technicians.show', $row) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="View Profile">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('admin.master.technicians.edit', $row) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5" title="Edit Profile">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <!-- Delete Form -->
                                <form action="{{ route('admin.master.technicians.destroy', $row) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this technician profile?');" class="d-inline">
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
                        <td colspan="8" class="text-center py-5 text-white-50">
                            <i class="bi bi-wrench fs-2 d-block mb-3 text-secondary animate-spin-slow"></i>
                            <span>No technician profiles found matching the search criteria.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination links -->
    @if ($technicians->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $technicians->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
