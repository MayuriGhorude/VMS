<div class="row g-3">
    <!-- Work Code -->
    <div class="col-md-3">
        <label for="work_code" class="form-label text-white-50 fw-semibold">Work / Labour Code <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('work_code') is-invalid @enderror" id="work_code" name="work_code" value="{{ old('work_code', $workMaster->work_code) }}" placeholder="e.g. LBR-GN-001" required>
        @error('work_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Work Name -->
    <div class="col-md-5">
        <label for="work_name" class="form-label text-white-50 fw-semibold">Work / Labour Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('work_name') is-invalid @enderror" id="work_name" name="work_name" value="{{ old('work_name', $workMaster->work_name) }}" placeholder="e.g. Denting and Scratch Removal" required>
        @error('work_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Work Category -->
    <div class="col-md-4">
        <label for="work_category" class="form-label text-white-50 fw-semibold">Work Category <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('work_category') is-invalid @enderror" id="work_category" name="work_category" required>
            <option value="" disabled {{ old('work_category', $workMaster->work_category) ? '' : 'selected' }}>Select Category</option>
            @foreach($categories as $category)
                <option value="{{ $category }}" {{ old('work_category', $workMaster->work_category) === $category ? 'selected' : '' }}>{{ $category }}</option>
            @endforeach
        </select>
        @error('work_category')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Labour Charge (Fixed Amount) -->
    <div class="col-md-6">
        <label for="labour_charge" class="form-label text-white-50 fw-semibold">Labour Charge (Fixed Amount) <span class="text-danger">*</span></label>
        <input type="number" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('labour_charge') is-invalid @enderror" id="labour_charge" name="labour_charge" value="{{ old('labour_charge', $workMaster->labour_charge) }}" min="0" step="0.01" placeholder="e.g. 1500.00" required>
        @error('labour_charge')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- GST Percentage -->
    <div class="col-md-3">
        <label for="gst_percentage" class="form-label text-white-50 fw-semibold">GST Percentage (%) <span class="text-danger">*</span></label>
        <input type="number" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('gst_percentage') is-invalid @enderror" id="gst_percentage" name="gst_percentage" value="{{ old('gst_percentage', $workMaster->gst_percentage ?? 18.00) }}" min="0" max="100" step="0.01" placeholder="e.g. 18.00" required>
        @error('gst_percentage')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-3">
        <label for="status" class="form-label text-white-50 fw-semibold">Status <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="Active" {{ old('status', $workMaster->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $workMaster->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Description -->
    <div class="col-12">
        <label for="description" class="form-label text-white-50 fw-semibold">Service Description</label>
        <textarea class="form-control bg-dark text-white border-secondary shadow-none-focus @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Describe the scope of labour service, tools needed or specific service checklists...">{{ old('description', $workMaster->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
