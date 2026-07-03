@extends('admin.layouts.app')

@section('title', 'Edit Registration: ' . $vehicle->registration_no)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Edit Vehicle Registration</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Modify configuration details for vehicle registration: <strong class="text-white">{{ $vehicle->registration_no }}</strong></p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.vehicles.show', $vehicle) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-x-circle"></i> Cancel
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="glass-card p-4">
            <form action="{{ route('admin.vehicles.update', $vehicle) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Form Fields Subview -->
                @include('admin.vehicle._form')

                <!-- Actions -->
                <div class="d-flex justify-content-end gap-2 border-top border-secondary border-opacity-50 pt-3 mt-4">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
                        <i class="bi bi-check-circle-fill"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
