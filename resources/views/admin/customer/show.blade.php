@extends('admin.layouts.app')

@section('title', 'Customer Details: ' . $customer->customer_name)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Customer Card</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Showing comprehensive parameters for customer: <strong class="text-white">{{ $customer->customer_name }}</strong></p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Directory
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Main Customer Card -->
    <div class="col-lg-8">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50 pb-3 mb-4">
                <div>
                    <h5 class="text-white mb-1 fw-bold">{{ $customer->customer_name }}</h5>
                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">Type: {{ $customer->customer_type }}</span>
                </div>
                <div class="text-end">
                    <span class="d-block text-white-50 fs-7">Customer Status</span>
                    <span class="badge {{ $customer->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $customer->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-3 py-1.5 fs-7 fw-semibold">
                        {{ $customer->status }}
                    </span>
                </div>
            </div>

            <!-- Parameters Grid -->
            <h6 class="text-primary fw-bold mb-3"><i class="bi bi-person-circle me-2"></i> Profile & Contacts</h6>
            <div class="row g-3 mb-4">
                @if ($customer->customer_type === 'Corporate')
                    <div class="col-md-12">
                        <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                            <small class="text-white-50 d-block fs-7 mb-1">Company Name</small>
                            <span class="fw-bold text-white fs-6"><i class="bi bi-building text-primary me-2"></i> {{ $customer->company_name }}</span>
                        </div>
                    </div>
                @endif

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                        <small class="text-white-50 d-block fs-7 mb-1">Primary Mobile No</small>
                        <span class="fw-semibold text-white"><i class="bi bi-telephone text-primary me-2"></i> {{ $customer->mobile_no }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                        <small class="text-white-50 d-block fs-7 mb-1">Alternate Mobile No</small>
                        <span class="fw-semibold text-white"><i class="bi bi-telephone text-primary me-2"></i> {{ $customer->alternate_mobile_no ?: 'N/A' }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                        <small class="text-white-50 d-block fs-7 mb-1">Email Address</small>
                        <span class="fw-semibold text-white"><i class="bi bi-envelope text-primary me-2"></i> {{ $customer->email ?: 'N/A' }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                        <small class="text-white-50 d-block fs-7 mb-1">GST Registration No</small>
                        <span class="fw-semibold text-white"><i class="bi bi-file-earmark-text text-primary me-2"></i> {{ $customer->gst_no ?: 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <!-- Address info -->
            <h6 class="text-info fw-bold mb-3"><i class="bi bi-geo-alt me-2"></i> Registered Address</h6>
            <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                <span class="d-block text-white mb-2">{{ $customer->address }}</span>
                <span class="text-white-50 fs-7">City: <strong class="text-white">{{ $customer->city }}</strong> &bull; State: <strong class="text-white">{{ $customer->state }}</strong> &bull; Pincode: <strong class="text-white">{{ $customer->pincode }}</strong></span>
            </div>
        </div>
    </div>

    <!-- Auditing Summary -->
    <div class="col-lg-4">
        <div class="glass-card p-4 h-100 d-flex flex-column">
            <h6 class="text-warning fw-bold mb-3 border-bottom border-secondary border-opacity-30 pb-2"><i class="bi bi-journal-check me-2"></i> Settlement Profile</h6>

            <div class="mb-3.5">
                <small class="text-white-50 d-block fs-7 mb-1">Created By</small>
                <span class="fw-semibold text-white-50 d-block fs-7"><i class="bi bi-person-fill"></i> {{ $customer->creator->name ?? 'System' }}</span>
            </div>

            <div class="mb-4">
                <small class="text-white-50 d-block fs-7 mb-1">Registration Date</small>
                <span class="fw-semibold text-white-50 fs-7"><i class="bi bi-calendar3"></i> {{ $customer->created_at->format('M d, Y h:i A') }}</span>
            </div>

            <div class="d-flex flex-column gap-2 mt-auto border-top border-secondary border-opacity-30 pt-3">
                <form action="{{ route('admin.customers.toggle', $customer) }}" method="POST" class="w-100">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill w-100 py-2">
                        Toggle Status
                    </button>
                </form>

                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-primary btn-sm rounded-pill w-100 py-2 d-flex align-items-center justify-content-center gap-2" style="background: var(--primary-gradient); border: none;">
                    <i class="bi bi-pencil-square"></i> Edit Profile
                </a>

                <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this customer?');" class="w-100">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill w-100 py-2 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-trash3-fill"></i> Delete Customer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
