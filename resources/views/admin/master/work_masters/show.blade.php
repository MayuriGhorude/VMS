@extends('admin.layouts.app')

@section('title', 'Labour Service Details: ' . $workMaster->work_code)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Work / Labour Service Profile</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Showing details for registered service code: <strong class="text-white">{{ $workMaster->work_code }}</strong></p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.master.work-masters.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Services
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Summary Card -->
    <div class="col-md-8">
        <div class="glass-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50 pb-3 mb-4">
                <div>
                    <h5 class="text-white mb-1 fw-bold">{{ $workMaster->work_name }}</h5>
                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">Category: {{ $workMaster->work_category }}</span>
                </div>
                <div class="text-end">
                    <span class="d-block text-white-50 fs-7">Service Status</span>
                    <span class="badge {{ $workMaster->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $workMaster->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-3 py-1.5 fs-7 fw-semibold">
                        {{ $workMaster->status }}
                    </span>
                </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
                <h6 class="text-primary fw-semibold mb-2"><i class="bi bi-info-circle me-2"></i> Service Description</h6>
                <div class="bg-secondary bg-opacity-10 p-3 rounded-3 border border-secondary border-opacity-20">
                    <p class="text-white-50 mb-0">{{ $workMaster->description ?? 'No description specified for this service.' }}</p>
                </div>
            </div>

            <!-- Creation Log Metadata -->
            <div class="border-top border-secondary border-opacity-30 pt-3">
                <small class="text-white-50">Logged By: <strong class="text-white">{{ $workMaster->creator->name ?? 'System' }}</strong> at {{ $workMaster->created_at->format('M d, Y h:i A') }}</small>
            </div>
        </div>
    </div>

    <!-- Pricing Summary Card -->
    <div class="col-md-4">
        <div class="glass-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <h6 class="text-warning fw-bold mb-3 pb-2 border-bottom border-secondary border-opacity-30"><i class="bi bi-cash-coin me-2"></i> Labour Costing Card</h6>
                
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-white-50">Labour Charge (Fixed):</span>
                    <span class="fw-bold text-white fs-6 fw-mono">{{ number_format($workMaster->labour_charge, 2) }}</span>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-white-50">GST Rate:</span>
                    <span class="fw-bold text-white fs-6 fw-mono">{{ number_format($workMaster->gst_percentage, 2) }}%</span>
                </div>

                <hr class="border-secondary border-opacity-30 my-3">

                <!-- Totals -->
                @php
                    $baseLabour = $workMaster->labour_charge;
                    $gstAmount = ($baseLabour * $workMaster->gst_percentage) / 100;
                    $totalCost = $baseLabour + $gstAmount;
                @endphp
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-white-50">Base Labour Total:</span>
                    <span class="fw-semibold text-white fw-mono">{{ number_format($baseLabour, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-white-50">GST Amount:</span>
                    <span class="fw-semibold text-white-50 fw-mono">+ {{ number_format($gstAmount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center bg-warning bg-opacity-10 p-3 rounded-3 border border-warning border-opacity-10 mb-3">
                    <span class="fw-bold text-warning">Total Cost (INR):</span>
                    <span class="fw-bold text-warning fs-5 fw-mono">{{ number_format($totalCost, 2) }}</span>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="d-flex gap-2 border-top border-secondary border-opacity-30 pt-3">
                <a href="{{ route('admin.master.work-masters.edit', $workMaster) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 flex-grow-1 d-flex align-items-center justify-content-center gap-2" style="background: var(--primary-gradient); border: none;">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>
                <form action="{{ route('admin.master.work-masters.destroy', $workMaster) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this labour service master?');" class="flex-grow-1">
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
