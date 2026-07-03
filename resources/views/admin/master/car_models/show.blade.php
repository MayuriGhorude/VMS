@extends('admin.layouts.app')

@section('title', 'Model Profile: ' . $car_model->model_name)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Model Profile Details</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Model: <strong class="text-white">{{ $car_model->model_name }}</strong></p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.master.car-models.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Models
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Model profile -->
    <div class="col-lg-6">
        <div class="glass-card p-4">
            <h5 class="text-white mb-3 fw-bold"><i class="bi bi-info-circle text-primary me-2"></i> Model Specifications</h5>
            <div class="bg-secondary bg-opacity-20 rounded-3 p-3 mb-3 border border-secondary border-opacity-25">
                <small class="text-white-50 d-block fs-7 mb-1">Brand Manufacturer</small>
                <span class="fw-semibold text-white">{{ $car_model->company->company_name ?? 'N/A' }}</span>
            </div>
            <div class="bg-secondary bg-opacity-20 rounded-3 p-3 mb-3 border border-secondary border-opacity-25">
                <small class="text-white-50 d-block fs-7 mb-1">Model Name</small>
                <span class="fw-bold text-white fs-5">{{ $car_model->model_name }}</span>
            </div>
            <div class="bg-secondary bg-opacity-20 rounded-3 p-3 mb-3 border border-secondary border-opacity-25">
                <small class="text-white-50 d-block fs-7 mb-1">Active Status</small>
                <span class="badge {{ $car_model->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $car_model->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-2.5 py-1">
                    {{ $car_model->status }}
                </span>
            </div>
            <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-25">
                <small class="text-white-50 d-block fs-7 mb-1">Created By</small>
                <span class="text-white-50 fs-7"><i class="bi bi-person-fill me-1"></i> {{ $car_model->creator->name ?? 'System' }}</span>
                <small class="text-muted d-block" style="font-size: 0.7rem;">{{ $car_model->created_at->format('M d, Y h:i A') }}</small>
            </div>
        </div>
    </div>

    <!-- Sub models under this model -->
    <div class="col-lg-6">
        <div class="glass-card p-4">
            <h5 class="text-white mb-3 fw-bold"><i class="bi bi-list-task text-primary me-2"></i> Associated Sub Models</h5>
            <ul class="list-group list-group-flush bg-transparent border-secondary border-opacity-25">
                @forelse($car_model->subModels as $sub)
                    <li class="list-group-item bg-transparent text-white-50 border-secondary border-opacity-25 d-flex justify-content-between align-items-center px-0">
                        <span>
                            <i class="bi bi-chevron-right text-primary me-2"></i> 
                            {{ $sub->sub_model_name }} 
                            <small class="text-muted">({{ $sub->fuel_type }} &bull; {{ $sub->transmission }})</small>
                        </span>
                        <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2 py-0.5 fs-7">{{ $sub->status }}</span>
                    </li>
                @empty
                    <li class="list-group-item bg-transparent text-muted px-0 border-0">No sub models registered for this model.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
