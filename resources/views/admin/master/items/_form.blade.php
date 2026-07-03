<div class="row g-3">
    <!-- Type -->
    <div class="col-md-6">
        <label for="type" class="form-label text-white-50 fw-semibold">Item Type <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('type') is-invalid @enderror" id="type" name="type" required>
            <option value="" disabled {{ old('type', $item->type) ? '' : 'selected' }}>Select Type</option>
            <option value="Material" {{ old('type', $item->type) === 'Material' ? 'selected' : '' }}>Material</option>
            <option value="Service" {{ old('type', $item->type) === 'Service' ? 'selected' : '' }}>Service</option>
        </select>
        @error('type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Item Code -->
    <div class="col-md-6">
        <label for="item_code" class="form-label text-white-50 fw-semibold">Item Code (Unique) <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('item_code') is-invalid @enderror" id="item_code" name="item_code" value="{{ old('item_code', $item->item_code) }}" placeholder="e.g. ITM-0091" required>
        @error('item_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Item Name -->
    <div class="col-md-6">
        <label for="item_name" class="form-label text-white-50 fw-semibold">Item Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('item_name') is-invalid @enderror" id="item_name" name="item_name" value="{{ old('item_name', $item->item_name) }}" placeholder="e.g. Dell Monitor 24\"" required>
        @error('item_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Brand -->
    <div class="col-md-6">
        <label for="brand" class="form-label text-white-50 fw-semibold">Brand <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('brand') is-invalid @enderror" id="brand" name="brand" value="{{ old('brand', $item->brand) }}" placeholder="e.g. Dell" required>
        @error('brand')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-12">
        <label for="status" class="form-label text-white-50 fw-semibold">Status <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="Active" {{ old('status', $item->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $item->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Description -->
    <div class="col-md-12">
        <label for="description" class="form-label text-white-50 fw-semibold">Description</label>
        <textarea class="form-control bg-dark text-white border-secondary shadow-none-focus @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Enter optional item description details...">{{ old('description', $item->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
