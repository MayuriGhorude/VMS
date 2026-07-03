<div class="row g-3">
    <!-- Employee Code -->
    <div class="col-md-3">
        <label for="employee_code" class="form-label text-white-50 fw-semibold">Employee Code <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('employee_code') is-invalid @enderror" id="employee_code" name="employee_code" value="{{ old('employee_code', $serviceAdvisor->employee_code) }}" placeholder="e.g. ADV-2026-01" required>
        @error('employee_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Advisor Name -->
    <div class="col-md-5">
        <label for="advisor_name" class="form-label text-white-50 fw-semibold">Advisor Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('advisor_name') is-invalid @enderror" id="advisor_name" name="advisor_name" value="{{ old('advisor_name', $serviceAdvisor->advisor_name) }}" placeholder="e.g. Vikram Malhotra" required>
        @error('advisor_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Mobile No -->
    <div class="col-md-4">
        <label for="mobile_no" class="form-label text-white-50 fw-semibold">Mobile Number <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('mobile_no') is-invalid @enderror" id="mobile_no" name="mobile_no" value="{{ old('mobile_no', $serviceAdvisor->mobile_no) }}" placeholder="e.g. 9823014567" maxlength="10" required>
        @error('mobile_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Alternate Mobile No -->
    <div class="col-md-4">
        <label for="alternate_mobile_no" class="form-label text-white-50 fw-semibold">Alternate Mobile No</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('alternate_mobile_no') is-invalid @enderror" id="alternate_mobile_no" name="alternate_mobile_no" value="{{ old('alternate_mobile_no', $serviceAdvisor->alternate_mobile_no) }}" placeholder="e.g. 9811022334" maxlength="10">
        @error('alternate_mobile_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email -->
    <div class="col-md-4">
        <label for="email" class="form-label text-white-50 fw-semibold">Email Address</label>
        <input type="email" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $serviceAdvisor->email) }}" placeholder="e.g. vikram@vms.com">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- City -->
    <div class="col-md-4">
        <label for="city" class="form-label text-white-50 fw-semibold">City <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $serviceAdvisor->city) }}" placeholder="e.g. New Delhi" required>
        @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Joining Date -->
    <div class="col-md-4">
        <label for="joining_date" class="form-label text-white-50 fw-semibold">Joining Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('joining_date') is-invalid @enderror" id="joining_date" name="joining_date" value="{{ old('joining_date', $serviceAdvisor->joining_date ? \Carbon\Carbon::parse($serviceAdvisor->joining_date)->format('Y-m-d') : date('Y-m-d')) }}" required>
        @error('joining_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Experience Years -->
    <div class="col-md-4">
        <label for="experience_years" class="form-label text-white-50 fw-semibold">Experience Years</label>
        <input type="number" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('experience_years') is-invalid @enderror" id="experience_years" name="experience_years" value="{{ old('experience_years', $serviceAdvisor->experience_years ?? 0) }}" min="0" max="60" step="0.5" placeholder="e.g. 8.0">
        @error('experience_years')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Designation -->
    <div class="col-md-4">
        <label for="designation" class="form-label text-white-50 fw-semibold">Designation <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('designation') is-invalid @enderror" id="designation" name="designation" required>
            <option value="" disabled {{ old('designation', $serviceAdvisor->designation) ? '' : 'selected' }}>Select Designation</option>
            @foreach($designations as $desig)
                <option value="{{ $desig }}" {{ old('designation', $serviceAdvisor->designation) === $desig ? 'selected' : '' }}>{{ $desig }}</option>
            @endforeach
        </select>
        @error('designation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-4">
        <label for="status" class="form-label text-white-50 fw-semibold">Status <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="Active" {{ old('status', $serviceAdvisor->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $serviceAdvisor->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Address -->
    <div class="col-12">
        <label for="address" class="form-label text-white-50 fw-semibold">Residential Address <span class="text-danger">*</span></label>
        <textarea class="form-control bg-dark text-white border-secondary shadow-none-focus @error('address') is-invalid @enderror" id="address" name="address" rows="3" placeholder="Residential location details..." required>{{ old('address', $serviceAdvisor->address) }}</textarea>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
