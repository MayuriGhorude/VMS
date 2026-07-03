<div class="row g-3">
    <!-- Car Model -->
    <div class="col-md-6">
        <label for="car_model_id" class="form-label text-white-50 fw-semibold">Car Model <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('car_model_id') is-invalid @enderror" id="car_model_id" name="car_model_id" required>
            <option value="" disabled {{ old('car_model_id', $subModel->car_model_id) ? '' : 'selected' }}>Select Model</option>
            @foreach($models as $model)
                <option value="{{ $model->id }}" {{ old('car_model_id', $subModel->car_model_id) == $model->id ? 'selected' : '' }}>
                    {{ $model->company->company_name ?? 'N/A' }} - {{ $model->model_name }}
                </option>
            @endforeach
        </select>
        @error('car_model_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Sub Model Name -->
    <div class="col-md-6">
        <label for="sub_model_name" class="form-label text-white-50 fw-semibold">Sub Model Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('sub_model_name') is-invalid @enderror" id="sub_model_name" name="sub_model_name" value="{{ old('sub_model_name', $subModel->sub_model_name) }}" placeholder="e.g. LXi, VXi, ZXi, EcoBoost" required>
        @error('sub_model_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Fuel Type -->
    <div class="col-md-6">
        <label for="fuel_type" class="form-label text-white-50 fw-semibold">Fuel Type <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('fuel_type') is-invalid @enderror" id="fuel_type" name="fuel_type" required>
            <option value="" disabled {{ old('fuel_type', $subModel->fuel_type) ? '' : 'selected' }}>Select Fuel</option>
            @foreach(['Petrol', 'Diesel', 'EV', 'CNG', 'Hybrid'] as $fuel)
                <option value="{{ $fuel }}" {{ old('fuel_type', $subModel->fuel_type) === $fuel ? 'selected' : '' }}>{{ $fuel }}</option>
            @endforeach
        </select>
        @error('fuel_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Transmission -->
    <div class="col-md-6">
        <label for="transmission" class="form-label text-white-50 fw-semibold">Transmission <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('transmission') is-invalid @enderror" id="transmission" name="transmission" required>
            <option value="" disabled {{ old('transmission', $subModel->transmission) ? '' : 'selected' }}>Select Transmission</option>
            @foreach(['Manual', 'Automatic'] as $trans)
                <option value="{{ $trans }}" {{ old('transmission', $subModel->transmission) === $trans ? 'selected' : '' }}>{{ $trans }}</option>
            @endforeach
        </select>
        @error('transmission')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Variant -->
    <div class="col-md-6">
        <label for="variant" class="form-label text-white-50 fw-semibold">Variant / Trim (Optional)</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('variant') is-invalid @enderror" id="variant" name="variant" value="{{ old('variant', $subModel->variant) }}" placeholder="e.g. 1.2L, 1.5L Eco">
        @error('variant')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-6">
        <label for="status" class="form-label text-white-50 fw-semibold">Status <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="Active" {{ old('status', $subModel->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $subModel->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
