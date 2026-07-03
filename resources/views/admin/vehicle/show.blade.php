@extends('admin.layouts.app')

@section('title', 'Vehicle Details: ' . $vehicle->registration_no)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Vehicle Specifications Card</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Showing comprehensive parameters for vehicle: <strong class="text-white">{{ $vehicle->registration_no }}</strong></p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Directory
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Specifications & Specs -->
    <div class="col-lg-8">
        <div class="glass-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50 pb-3 mb-4">
                <div>
                    <h5 class="text-white mb-1 fw-bold">{{ $vehicle->registration_no }}</h5>
                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">Owner: {{ $vehicle->customer->customer_name }}</span>
                </div>
                <div class="text-end">
                    <span class="d-block text-white-50 fs-7">Status</span>
                    <span class="badge {{ $vehicle->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $vehicle->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-3 py-1.5 fs-7 fw-semibold">
                        {{ $vehicle->status }}
                    </span>
                </div>
            </div>

            <!-- Parameters Grid -->
            <h6 class="text-primary fw-bold mb-3"><i class="bi bi-info-circle-fill me-2"></i> Brand & Model Profile</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Company / Brand</small>
                        <span class="fw-semibold text-white">{{ $vehicle->company->company_name ?? 'N/A' }}</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Car Model</small>
                        <span class="fw-semibold text-white">{{ $vehicle->model->model_name ?? 'N/A' }}</span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Sub Model / Trim</small>
                        <span class="fw-semibold text-white">{{ $vehicle->subModel->sub_model_name ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <!-- Technical details -->
            <h6 class="text-info fw-bold mb-3"><i class="bi bi-tools me-2"></i> Technical Specifications</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Engine Number</small>
                        <span class="fw-semibold text-white fw-mono">{{ $vehicle->engine_no }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Chassis Number (VIN)</small>
                        <span class="fw-semibold text-white fw-mono">{{ $vehicle->chassis_no }}</span>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Vehicle Color</small>
                        <span class="fw-semibold text-white">{{ $vehicle->vehicle_color }}</span>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Manufacturing Year</small>
                        <span class="fw-semibold text-white">{{ $vehicle->manufacturing_year }}</span>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Fuel Category</small>
                        <span class="fw-semibold text-white">{{ $vehicle->fuel_type }}</span>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Transmission Mode</small>
                        <span class="fw-semibold text-white">{{ $vehicle->transmission }}</span>
                    </div>
                </div>
            </div>

            <!-- Registration details -->
            <h6 class="text-warning fw-bold mb-3"><i class="bi bi-file-earmark-text-fill me-2"></i> Registration & RTO details</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">RC Book / Card Number</small>
                        <span class="fw-semibold text-white fw-mono">{{ $vehicle->rc_number }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Registration Date</small>
                        <span class="fw-semibold text-white"><i class="bi bi-calendar-event me-2"></i> {{ \Carbon\Carbon::parse($vehicle->registration_date)->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Insurance Covered Cover Profile -->
    <div class="col-lg-4">
        <div class="glass-card p-4 h-100 d-flex flex-column">
            <h6 class="text-warning fw-bold mb-3 border-bottom border-secondary border-opacity-30 pb-2"><i class="bi bi-shield-check me-2"></i> Insurance Cover details</h6>

            <div class="mb-3.5">
                <small class="text-white-50 d-block fs-7 mb-1">Insurance Provider</small>
                <span class="fw-bold text-white fs-6">{{ $vehicle->insurance_company ?: 'N/A' }}</span>
            </div>

            <div class="mb-3.5">
                <small class="text-white-50 d-block fs-7 mb-1">Policy Certificate No</small>
                <span class="fw-semibold text-white fw-mono">{{ $vehicle->insurance_policy_no ?: 'N/A' }}</span>
            </div>

            <div class="mb-4">
                <small class="text-white-50 d-block fs-7 mb-1">Insurance Expiry Date</small>
                <span class="fw-semibold text-white">
                    @if($vehicle->insurance_expiry_date)
                        <i class="bi bi-calendar-x me-2 text-danger"></i> {{ \Carbon\Carbon::parse($vehicle->insurance_expiry_date)->format('M d, Y') }}
                    @else
                        N/A
                    @endif
                </span>
            </div>

            <div class="mt-auto border-top border-secondary border-opacity-30 pt-3">
                <small class="text-white-50 d-block fs-7 mb-1">Created By</small>
                <span class="fw-semibold text-white-50 d-block fs-7"><i class="bi bi-person-fill"></i> {{ $vehicle->creator->name ?? 'System' }}</span>
                <small class="text-muted d-block" style="font-size: 0.7rem;">{{ $vehicle->created_at->format('M d, Y h:i A') }}</small>
            </div>
        </div>
    </div>
</div>

<!-- Footer Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="glass-card p-3 d-flex justify-content-end gap-2">
            <form action="{{ route('admin.vehicles.toggle', $vehicle) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
                    Toggle Status
                </button>
            </form>

            <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
                <i class="bi bi-pencil-square"></i> Edit Profile
            </a>

            <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this vehicle?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                    <i class="bi bi-trash3-fill"></i> Delete Registration
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
