<div class="row g-3">
    <!-- Brand Company -->
    <div class="col-md-12">
        <label for="car_company_id" class="form-label text-white-50 fw-semibold">Car Brand / Company <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('car_company_id') is-invalid @enderror" id="car_company_id" name="car_company_id" required>
            <option value="" disabled {{ old('car_company_id', $model->car_company_id) ? '' : 'selected' }}>Select Brand</option>
            @foreach($companies as $company)
                <option value="{{ $company->id }}" {{ old('car_company_id', $model->car_company_id) == $company->id ? 'selected' : '' }}>{{ $company->company_name }}</option>
            @endforeach
        </select>
        @error('car_company_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Model Name -->
    <div class="col-md-12">
        <label for="model_name" class="form-label text-white-50 fw-semibold">Model Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('model_name') is-invalid @enderror" id="model_name" name="model_name" value="{{ old('model_name', $model->model_name) }}" placeholder="e.g. Corolla, Civic, Mustang" required>
        @error('model_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-12">
        <label for="status" class="form-label text-white-50 fw-semibold">Status <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="Active" {{ old('status', $model->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $model->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
