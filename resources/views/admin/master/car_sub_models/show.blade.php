@extends('admin.layouts.app')

@section('title', 'Sub Model Profile: ' . $car_sub_model->sub_model_name)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Sub Model Profile Details</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Sub Model Name: <strong class="text-white">{{ $car_sub_model->sub_model_name }}</strong></p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.master.car-sub-models.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Sub Models
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8 mx-auto">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50 pb-3 mb-4">
                <div>
                    <h5 class="text-white mb-1 fw-bold">{{ $car_sub_model->sub_model_name }}</h5>
                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">Parent: {{ $car_sub_model->model->company->company_name ?? 'N/A' }} {{ $car_sub_model->model->model_name ?? 'N/A' }}</span>
                </div>
                <div class="text-end">
                    <span class="d-block text-white-50 fs-7">Status</span>
                    <span class="badge {{ $car_sub_model->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $car_sub_model->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-3 py-1.5 fs-7 fw-semibold">
                        {{ $car_sub_model->status }}
                    </span>
                </div>
            </div>

            <!-- Parameters Grid -->
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                        <small class="text-white-50 d-block fs-7 mb-1">Fuel Category</small>
                        <span class="fw-semibold text-white"><i class="bi bi-fuel-pump text-primary me-2"></i> {{ $car_sub_model->fuel_type }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                        <small class="text-white-50 d-block fs-7 mb-1">Transmission Mode</small>
                        <span class="fw-semibold text-white"><i class="bi bi-gear text-primary me-2"></i> {{ $car_sub_model->transmission }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                        <small class="text-white-50 d-block fs-7 mb-1">Variant / Engine Trim</small>
                        <span class="fw-semibold text-white"><i class="bi bi-bookmark text-primary me-2"></i> {{ $car_sub_model->variant ?: 'Standard Variant' }}</span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                        <small class="text-white-50 d-block fs-7 mb-1">Created By</small>
                        <span class="text-white-50 fs-7 d-block"><i class="bi bi-person-fill me-1"></i> {{ $car_sub_model->creator->name ?? 'System' }}</span>
                        <small class="text-muted" style="font-size: 0.7rem;">{{ $car_sub_model->created_at->format('M d, Y h:i A') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
