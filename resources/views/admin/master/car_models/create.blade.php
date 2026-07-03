@extends('admin.layouts.app')

@section('title', 'Add Car Model')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Add Car Model</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Link a new model name to a registered car manufacturer.</p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.master.car-models.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Cancel & Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mx-auto">
        <div class="glass-card p-4">
            <form action="{{ route('admin.master.car-models.store') }}" method="POST">
                @csrf

                @include('admin.master.car_models._form')

                <div class="d-flex justify-content-end gap-2 border-top border-secondary border-opacity-50 pt-3 mt-4">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
                        <i class="bi bi-check-circle-fill"></i> Save Model
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
