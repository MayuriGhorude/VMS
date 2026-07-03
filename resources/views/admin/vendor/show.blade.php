@extends('admin.layouts.app')

@section('title', 'Vendor Details: ' . $vendor->company_name)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Vendor Profile Card</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Showing comprehensive parameters for vendor: <strong class="text-white">{{ $vendor->company_name }}</strong></p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.vendors.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Directory
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Main profile & POC -->
    <div class="col-lg-8">
        <div class="glass-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50 pb-3 mb-4">
                <div>
                    <h5 class="text-white mb-1 fw-bold">{{ $vendor->company_name }}</h5>
                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">Category: {{ $vendor->vendor_for }}</span>
                </div>
                <div class="text-end">
                    <span class="d-block text-white-50 fs-7">Vendor Status</span>
                    <span class="badge {{ $vendor->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $vendor->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-3 py-1.5 fs-7 fw-semibold">
                        {{ $vendor->status }}
                    </span>
                </div>
            </div>

            <!-- Parameters Grid -->
            <h6 class="text-primary fw-bold mb-3"><i class="bi bi-building me-2"></i> Company Contact & Info</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Company Contact No</small>
                        <span class="fw-semibold text-white"><i class="bi bi-telephone text-primary me-2"></i> {{ $vendor->contact_no }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Company Email</small>
                        <span class="fw-semibold text-white"><i class="bi bi-envelope text-primary me-2"></i> {{ $vendor->email ?: 'N/A' }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">GST Registration No</small>
                        <span class="fw-semibold text-white"><i class="bi bi-file-earmark-text text-primary me-2"></i> {{ $vendor->gst_no ?: 'N/A' }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Office Address</small>
                        <span class="fw-semibold text-white">
                            <i class="bi bi-geo-alt text-primary me-2"></i> 
                            {{ $vendor->address }}{{ $vendor->city ? ', ' . $vendor->city : '' }}{{ $vendor->pincode ? ' - ' . $vendor->pincode : '' }}
                            @if(!$vendor->address && !$vendor->city) N/A @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- POC Details -->
            <h6 class="text-info fw-bold mb-3"><i class="bi bi-person-badge me-2"></i> Point of Contact Profile</h6>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Name & Designation</small>
                        <span class="fw-semibold text-white d-block">{{ $vendor->person_name ?: 'N/A' }}</span>
                        <small class="text-muted">{{ $vendor->point_of_contact ?: 'No Role Defined' }}</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">POC Mobile</small>
                        <span class="fw-semibold text-white"><i class="bi bi-phone text-info me-2"></i> {{ $vendor->person_mobile ?: 'N/A' }}</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">POC Personal Email</small>
                        <span class="fw-semibold text-white"><i class="bi bi-envelope text-info me-2"></i> {{ $vendor->person_email ?: 'N/A' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Settlement Bank Card -->
    <div class="col-lg-4">
        <div class="glass-card p-4 h-100 d-flex flex-column">
            <h6 class="text-warning fw-bold mb-3 border-bottom border-secondary border-opacity-30 pb-2"><i class="bi bi-credit-card me-2"></i> Settlement Bank Details</h6>

            <div class="mb-3.5">
                <small class="text-white-50 d-block fs-7 mb-1">Settlement Bank Name</small>
                <span class="fw-bold text-white fs-6">{{ $vendor->bank_name ?: 'N/A' }}</span>
            </div>

            <div class="mb-3.5">
                <small class="text-white-50 d-block fs-7 mb-1">Branch Location</small>
                <span class="fw-semibold text-white">{{ $vendor->branch ?: 'N/A' }}</span>
            </div>

            <div class="mb-3.5">
                <small class="text-white-50 d-block fs-7 mb-1">Account Category / Type</small>
                <span class="fw-semibold text-white">{{ $vendor->account_type ?: 'N/A' }}</span>
            </div>

            <div class="mb-3.5">
                <small class="text-white-50 d-block fs-7 mb-1">Settlement Account Number</small>
                <span class="fw-mono text-warning fs-6 fw-bold tracking-wide">{{ $vendor->account_number ?: 'N/A' }}</span>
            </div>

            <div class="mb-4">
                <small class="text-white-50 d-block fs-7 mb-1">Bank IFSC Code</small>
                <span class="fw-semibold text-white">{{ $vendor->ifsc_code ?: 'N/A' }}</span>
            </div>

            <div class="mt-auto border-top border-secondary border-opacity-30 pt-3">
                <small class="text-white-50 d-block fs-7 mb-1">Registered By</small>
                <span class="fw-semibold text-white-50 d-block fs-7"><i class="bi bi-person-fill"></i> {{ $vendor->creator->name ?? 'System' }}</span>
                <small class="text-muted d-block" style="font-size: 0.7rem;">{{ $vendor->created_at->format('M d, Y h:i A') }}</small>
            </div>
        </div>
    </div>
</div>

<!-- Footer Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="glass-card p-3 d-flex justify-content-end gap-2">
            <form action="{{ route('admin.vendors.toggle', $vendor) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
                    Toggle Status
                </button>
            </form>

            <a href="{{ route('admin.vendors.edit', $vendor) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
                <i class="bi bi-pencil-square"></i> Edit Profile
            </a>

            <form action="{{ route('admin.vendors.destroy', $vendor) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this vendor?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-trash3-fill"></i> Delete Vendor
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
