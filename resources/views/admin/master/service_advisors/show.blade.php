@extends('admin.layouts.app')

@section('title', 'Service Advisor Profile: ' . $serviceAdvisor->employee_code)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Service Advisor Credentials Profile</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Showing details for employee code: <strong class="text-white">{{ $serviceAdvisor->employee_code }}</strong></p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.master.service-advisors.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Directory
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Summary Card -->
    <div class="col-md-8">
        <div class="glass-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50 pb-3 mb-4">
                <div>
                    <h5 class="text-white mb-1 fw-bold">{{ $serviceAdvisor->advisor_name }}</h5>
                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">Designation: {{ $serviceAdvisor->designation }}</span>
                </div>
                <div class="text-end">
                    <span class="d-block text-white-50 fs-7">Employee Status</span>
                    <span class="badge {{ $serviceAdvisor->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $serviceAdvisor->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-3 py-1.5 fs-7 fw-semibold">
                        {{ $serviceAdvisor->status }}
                    </span>
                </div>
            </div>

            <!-- Parameters list -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Mobile Number</small>
                    <span class="text-white fw-semibold"><i class="bi bi-telephone text-primary me-2"></i> {{ $serviceAdvisor->mobile_no }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Alternate Mobile No</small>
                    <span class="text-white fw-semibold"><i class="bi bi-telephone-plus text-primary me-2"></i> {{ $serviceAdvisor->alternate_mobile_no ?? 'N/A' }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Email Address</small>
                    <span class="text-white fw-semibold"><i class="bi bi-envelope text-primary me-2"></i> {{ $serviceAdvisor->email ?? 'N/A' }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Joining Date</small>
                    <span class="text-white fw-semibold"><i class="bi bi-calendar-event text-primary me-2"></i> {{ \Carbon\Carbon::parse($serviceAdvisor->joining_date)->format('M d, Y') }}</span>
                </div>
                <div class="col-md-6">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Experience</small>
                    <span class="text-white fw-semibold"><i class="bi bi-award text-primary me-2"></i> {{ $serviceAdvisor->experience_years }} Years</span>
                </div>
                <div class="col-md-6">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">City</small>
                    <span class="text-white fw-semibold"><i class="bi bi-geo text-primary me-2"></i> {{ $serviceAdvisor->city }}</span>
                </div>
            </div>

            <!-- Residential Location -->
            <div class="mb-4">
                <h6 class="text-primary fw-semibold mb-2"><i class="bi bi-house me-2"></i> Residential Address</h6>
                <div class="bg-secondary bg-opacity-10 p-3 rounded-3 border border-secondary border-opacity-20">
                    <p class="text-white-50 mb-0">{{ $serviceAdvisor->address }}</p>
                </div>
            </div>

            <!-- Creation Log Metadata -->
            <div class="border-top border-secondary border-opacity-30 pt-3">
                <small class="text-white-50">Logged By: <strong class="text-white">{{ $serviceAdvisor->creator->name ?? 'System' }}</strong> at {{ $serviceAdvisor->created_at->format('M d, Y h:i A') }}</small>
            </div>
        </div>
    </div>

    <!-- Actions Sidepanel -->
    <div class="col-md-4">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h6 class="text-warning fw-bold mb-3 pb-2 border-bottom border-secondary border-opacity-30"><i class="bi bi-person-workspace me-2"></i> Service Advisor Card</h6>
                <p class="text-white-50 small">Service advisors direct client repair interactions, perform initial vehicle inspections, record customer repair intents, and authorize billing invoices.</p>
                
                <div class="bg-secondary bg-opacity-20 rounded-3 p-3 text-center border border-secondary border-opacity-20 my-4">
                    <h1 class="display-6 fw-bold text-white mb-0 fw-mono">{{ $serviceAdvisor->experience_years }}</h1>
                    <span class="text-white-50 fs-7.5 text-uppercase">Years of Experience</span>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="d-flex gap-2 border-top border-secondary border-opacity-30 pt-3">
                <a href="{{ route('admin.master.service-advisors.edit', $serviceAdvisor) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 flex-grow-1 d-flex align-items-center justify-content-center gap-2" style="background: var(--primary-gradient); border: none;">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>
                <form action="{{ route('admin.master.service-advisors.destroy', $serviceAdvisor) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this service advisor profile?');" class="flex-grow-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 py-2 w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-trash3-fill"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
