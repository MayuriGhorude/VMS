@extends('admin.layouts.app')

@section('title', 'Post Stock Adjustment')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Post Stock Adjustment Correction</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Create a stock quantity correction ledger entry (Increase or Decrease) for inventory audits.</p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.stock-adjustments.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-x-circle"></i> Cancel
        </a>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show bg-danger bg-opacity-10 border-danger border-opacity-25 text-danger rounded-3 mb-4 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-md-8 col-lg-7">
        <div class="glass-card p-4">
            <form action="{{ route('admin.stock-adjustments.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="item_id" class="form-label text-white-50 fw-semibold">Item to Adjust <span class="text-danger">*</span></label>
                    <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('item_id') is-invalid @enderror" id="item_id" name="item_id" required>
                        <option value="" disabled {{ !$selectedItem ? 'selected' : '' }}>Select Material Item</option>
                        @foreach($items as $itm)
                            <option value="{{ $itm->id }}" {{ (old('item_id') == $itm->id || ($selectedItem && $selectedItem->id == $itm->id)) ? 'selected' : '' }}>
                                {{ $itm->item_name }} ({{ $itm->item_code }}) [Current Stock: {{ $itm->current_stock }} {{ $itm->unit }}]
                            </option>
                        @endforeach
                    </select>
                    @error('item_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <!-- Adjustment Type -->
                    <div class="col-md-6">
                        <label for="adjustment_type" class="form-label text-white-50 fw-semibold">Adjustment Type <span class="text-danger">*</span></label>
                        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('adjustment_type') is-invalid @enderror" id="adjustment_type" name="adjustment_type" required>
                            <option value="Increase" {{ old('adjustment_type') === 'Increase' ? 'selected' : '' }}>Increase (Add to Stock)</option>
                            <option value="Decrease" {{ old('adjustment_type') === 'Decrease' ? 'selected' : '' }}>Decrease (Deduct from Stock)</option>
                        </select>
                        @error('adjustment_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Adjustment Date -->
                    <div class="col-md-6">
                        <label for="adjustment_date" class="form-label text-white-50 fw-semibold">Adjustment Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('adjustment_date') is-invalid @enderror" id="adjustment_date" name="adjustment_date" value="{{ old('adjustment_date', date('Y-m-d')) }}" required>
                        @error('adjustment_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <!-- Quantity -->
                    <div class="col-md-6">
                        <label for="quantity" class="form-label text-white-50 fw-semibold">Quantity <span class="text-danger">*</span></label>
                        <input type="number" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('quantity') is-invalid @enderror text-end" id="quantity" name="quantity" value="{{ old('quantity', '1.00') }}" min="0.01" step="0.01" required>
                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Rate (Visible for Increase only) -->
                    <div class="col-md-6" id="rate-container">
                        <label for="rate" class="form-label text-white-50 fw-semibold">Value Rate / Purchase Cost (INR) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('rate') is-invalid @enderror text-end" id="rate" name="rate" value="{{ old('rate', '0.00') }}" min="0.00" step="0.01">
                        @error('rate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Reason dropdown -->
                <div class="mb-3">
                    <label for="reason" class="form-label text-white-50 fw-semibold">Reason Category <span class="text-danger">*</span></label>
                    <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('reason') is-invalid @enderror" id="reason" name="reason" required>
                        <option value="" disabled selected>Select Audit Reason Code</option>
                        <option value="Damage" {{ old('reason') === 'Damage' ? 'selected' : '' }}>Damage</option>
                        <option value="Lost" {{ old('reason') === 'Lost' ? 'selected' : '' }}>Lost</option>
                        <option value="Physical Count" {{ old('reason') === 'Physical Count' ? 'selected' : '' }}>Physical Count (Audit Variance)</option>
                        <option value="Expired" {{ old('reason') === 'Expired' ? 'selected' : '' }}>Expired</option>
                        <option value="Other" {{ old('reason') === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remarks -->
                <div class="mb-4">
                    <label for="remarks" class="form-label text-white-50 fw-semibold">Narrative Remarks</label>
                    <textarea class="form-control bg-dark text-white border-secondary shadow-none-focus @error('remarks') is-invalid @enderror" id="remarks" name="remarks" rows="3" placeholder="Enter detailed auditing remarks or explanation here...">{{ old('remarks') }}</textarea>
                    @error('remarks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit -->
                <div class="d-flex justify-content-end gap-2 border-top border-secondary border-opacity-50 pt-3">
                    <button type="submit" class="btn btn-warning btn-sm rounded-pill px-4 py-2 text-dark fw-bold">
                        <i class="bi bi-check-circle-fill me-1"></i> Post Stock Adjustment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Instructions Guide -->
    <div class="col-md-4 col-lg-5">
        <div class="glass-card p-4">
            <h6 class="text-info fw-bold mb-3"><i class="bi bi-info-circle me-1"></i> Stock Adjustment Rules</h6>
            <ul class="text-white-50 small ps-3 mb-0">
                <li class="mb-2"><strong>Increase Stock</strong> will create a new virtual Inward stock batch using the specified Value Rate to feed FIFO logic correctly.</li>
                <li class="mb-2"><strong>Decrease Stock</strong> will automatically consume quantities from the oldest available stock batches (FIFO) and trace allocations.</li>
                <li class="mb-2">Adjustments immediately update Current Stock counts and generate **Stock Ledger Logs**.</li>
                <li>Adjustments can be **Reverted** at any time. Reversing an increase will verify if any quantities from that batch have been consumed by repairs before allowing deletion.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('adjustment_type');
    const rateContainer = document.getElementById('rate-container');
    const rateInput = document.getElementById('rate');

    function toggleRateField() {
        if (typeSelect.value === 'Increase') {
            rateContainer.style.display = 'block';
            rateInput.required = true;
        } else {
            rateContainer.style.display = 'none';
            rateInput.required = false;
        }
    }

    typeSelect.addEventListener('change', toggleRateField);
    toggleRateField();
});
</script>
@endsection
