@extends('admin.layouts.app')

@section('title', 'Register Vehicle')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Register New Vehicle</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Associate and log a new vehicle profile linked to a registered customer and manufacturer.</p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Cancel & Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="glass-card p-4">
            <form action="{{ route('admin.vehicles.store') }}" method="POST">
                @csrf

                <!-- Form Fields Subview -->
                @include('admin.vehicle._form')

                <!-- Actions -->
                <div class="d-flex justify-content-end gap-2 border-top border-secondary border-opacity-50 pt-3 mt-4">
                    <button type="reset" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
                        Reset Form
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
                        <i class="bi bi-check-circle-fill"></i> Save Registration
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
