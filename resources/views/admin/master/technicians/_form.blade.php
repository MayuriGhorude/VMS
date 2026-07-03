<div class="row g-3">
    <!-- Employee Code -->
    <div class="col-md-3">
        <label for="employee_code" class="form-label text-white-50 fw-semibold">Employee Code <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('employee_code') is-invalid @enderror" id="employee_code" name="employee_code" value="{{ old('employee_code', $technician->employee_code) }}" placeholder="e.g. EMP-2026-03" required>
        @error('employee_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Employee Name -->
    <div class="col-md-5">
        <label for="employee_name" class="form-label text-white-50 fw-semibold">Employee Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('employee_name') is-invalid @enderror" id="employee_name" name="employee_name" value="{{ old('employee_name', $technician->employee_name) }}" placeholder="e.g. Rahul Sharma" required>
        @error('employee_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Mobile No -->
    <div class="col-md-4">
        <label for="mobile_no" class="form-label text-white-50 fw-semibold">Mobile Number <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('mobile_no') is-invalid @enderror" id="mobile_no" name="mobile_no" value="{{ old('mobile_no', $technician->mobile_no) }}" placeholder="e.g. 9876543210" maxlength="10" required>
        @error('mobile_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email -->
    <div class="col-md-4">
        <label for="email" class="form-label text-white-50 fw-semibold">Email Address</label>
        <input type="email" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $technician->email) }}" placeholder="e.g. rahul@vms.com">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- City -->
    <div class="col-md-4">
        <label for="city" class="form-label text-white-50 fw-semibold">City <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $technician->city) }}" placeholder="e.g. Mumbai" required>
        @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Joining Date -->
    <div class="col-md-4">
        <label for="joining_date" class="form-label text-white-50 fw-semibold">Joining Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('joining_date') is-invalid @enderror" id="joining_date" name="joining_date" value="{{ old('joining_date', $technician->joining_date ? \Carbon\Carbon::parse($technician->joining_date)->format('Y-m-d') : date('Y-m-d')) }}" required>
        @error('joining_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Experience Years -->
    <div class="col-md-4">
        <label for="experience_years" class="form-label text-white-50 fw-semibold">Experience Years</label>
        <input type="number" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('experience_years') is-invalid @enderror" id="experience_years" name="experience_years" value="{{ old('experience_years', $technician->experience_years ?? 0) }}" min="0" max="60" step="0.5" placeholder="e.g. 5.5">
        @error('experience_years')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Specialization -->
    <div class="col-md-4">
        <label for="specialization" class="form-label text-white-50 fw-semibold">Specialization <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('specialization') is-invalid @enderror" id="specialization" name="specialization" required>
            <option value="" disabled {{ old('specialization', $technician->specialization) ? '' : 'selected' }}>Select Specialization</option>
            @foreach($specializations as $spec)
                <option value="{{ $spec }}" {{ old('specialization', $technician->specialization) === $spec ? 'selected' : '' }}>{{ $spec }}</option>
            @endforeach
        </select>
        @error('specialization')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-4">
        <label for="status" class="form-label text-white-50 fw-semibold">Status <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="Active" {{ old('status', $technician->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $technician->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Address -->
    <div class="col-12">
        <label for="address" class="form-label text-white-50 fw-semibold">Residential Address <span class="text-danger">*</span></label>
        <textarea class="form-control bg-dark text-white border-secondary shadow-none-focus @error('address') is-invalid @enderror" id="address" name="address" rows="3" placeholder="Residential location details..." required>{{ old('address', $technician->address) }}</textarea>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
