@extends('admin.layouts.app')

@section('title', 'Create Quotation')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Create Estimation Quotation</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Generate a pricing quotation for vehicle repairs. Can be initialized directly from a job card.</p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        @if($quotation->job_card_id)
            <a href="{{ route('admin.job-cards.show', $quotation->job_card_id) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i> Cancel & Return to Job Card
            </a>
        @else
            <a href="{{ route('admin.quotations.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i> Cancel & Back
            </a>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="glass-card p-4">
            <form action="{{ route('admin.quotations.store') }}" method="POST">
                @csrf

                <!-- Form Fields Subview -->
                @include('admin.quotations._form')

                <!-- Actions -->
                <div class="d-flex justify-content-end gap-2 border-top border-secondary border-opacity-50 pt-3 mt-4">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
                        <i class="bi bi-check-circle-fill"></i> Save Quotation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
