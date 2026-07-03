@extends('admin.layouts.app')

@section('title', 'Brand Profile: ' . $car_company->company_name)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Brand Profile Details</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Company Brand: <strong class="text-white">{{ $car_company->company_name }}</strong></p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.master.car-companies.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Brands
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Brand profile -->
    <div class="col-lg-6">
        <div class="glass-card p-4">
            <h5 class="text-white mb-3 fw-bold"><i class="bi bi-info-circle text-primary me-2"></i> Brand Specifications</h5>
            <div class="bg-secondary bg-opacity-20 rounded-3 p-3 mb-3 border border-secondary border-opacity-25">
                <small class="text-white-50 d-block fs-7 mb-1">Company Brand Name</small>
                <span class="fw-bold text-white fs-5">{{ $car_company->company_name }}</span>
            </div>
            <div class="bg-secondary bg-opacity-20 rounded-3 p-3 mb-3 border border-secondary border-opacity-25">
                <small class="text-white-50 d-block fs-7 mb-1">Active Status</small>
                <span class="badge {{ $car_company->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $car_company->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-2.5 py-1">
                    {{ $car_company->status }}
                </span>
            </div>
            <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                <small class="text-white-50 d-block fs-7 mb-1">Created By</small>
                <span class="text-white-50 fs-7"><i class="bi bi-person-fill me-1"></i> {{ $car_company->creator->name ?? 'System' }}</span>
                <small class="text-muted d-block" style="font-size: 0.7rem;">{{ $car_company->created_at->format('M d, Y h:i A') }}</small>
            </div>
        </div>
    </div>

    <!-- Models under this brand -->
    <div class="col-lg-6">
        <div class="glass-card p-4">
            <h5 class="text-white mb-3 fw-bold"><i class="bi bi-list-task text-primary me-2"></i> Associated Models</h5>
            <ul class="list-group list-group-flush bg-transparent border-secondary border-opacity-25">
                @forelse($car_company->models as $model)
                    <li class="list-group-item bg-transparent text-white-50 border-secondary border-opacity-25 d-flex justify-content-between align-items-center px-0">
                        <span><i class="bi bi-chevron-right text-primary me-2"></i> {{ $model->model_name }}</span>
                        <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2 py-0.5 fs-7">{{ $model->status }}</span>
                    </li>
                @empty
                    <li class="list-group-item bg-transparent text-muted px-0 border-0">No models registered for this brand.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
