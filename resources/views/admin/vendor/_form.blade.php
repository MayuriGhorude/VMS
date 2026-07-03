<!-- Section 1: Company Profile -->
<div class="row g-3 mb-4">
    <div class="col-12 border-bottom border-secondary border-opacity-30 pb-2">
        <h6 class="text-primary fw-bold mb-0"><i class="bi bi-building me-2"></i> Company Information</h6>
    </div>

    <!-- Company Name -->
    <div class="col-md-6">
        <label for="company_name" class="form-label text-white-50 fw-semibold">Company Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name', $vendor->company_name) }}" placeholder="e.g. Reliance Logistics Ltd" required>
        @error('company_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Vendor For -->
    <div class="col-md-6">
        <label for="vendor_for" class="form-label text-white-50 fw-semibold">Vendor For (Category) <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('vendor_for') is-invalid @enderror" id="vendor_for" name="vendor_for" value="{{ old('vendor_for', $vendor->vendor_for) }}" placeholder="e.g. Raw Material, IT Services" required>
        @error('vendor_for')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Contact Number -->
    <div class="col-md-4">
        <label for="contact_no" class="form-label text-white-50 fw-semibold">Company Contact No <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('contact_no') is-invalid @enderror" id="contact_no" name="contact_no" value="{{ old('contact_no', $vendor->contact_no) }}" placeholder="e.g. +91 22 4912 0000" required>
        @error('contact_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email -->
    <div class="col-md-4">
        <label for="email" class="form-label text-white-50 fw-semibold">Company Email Address</label>
        <input type="email" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $vendor->email) }}" placeholder="e.g. contact@reliance.com">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- GST No -->
    <div class="col-md-4">
        <label for="gst_no" class="form-label text-white-50 fw-semibold">GST Registration No</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('gst_no') is-invalid @enderror" id="gst_no" name="gst_no" value="{{ old('gst_no', $vendor->gst_no) }}" placeholder="e.g. 27AAACR1209D1Z4">
        @error('gst_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Address -->
    <div class="col-md-6">
        <label for="address" class="form-label text-white-50 fw-semibold">Office Address</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $vendor->address) }}" placeholder="e.g. Nariman Point, Block A">
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- City -->
    <div class="col-md-3">
        <label for="city" class="form-label text-white-50 fw-semibold">City</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $vendor->city) }}" placeholder="e.g. Mumbai">
        @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Pincode -->
    <div class="col-md-3">
        <label for="pincode" class="form-label text-white-50 fw-semibold">Pincode</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('pincode') is-invalid @enderror" id="pincode" name="pincode" value="{{ old('pincode', $vendor->pincode) }}" placeholder="e.g. 400021">
        @error('pincode')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-12">
        <label for="status" class="form-label text-white-50 fw-semibold">System Status <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="Active" {{ old('status', $vendor->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $vendor->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- Section 2: Contact Person Detail -->
<div class="row g-3 mb-4">
    <div class="col-12 border-bottom border-secondary border-opacity-30 pb-2">
        <h6 class="text-info fw-bold mb-0"><i class="bi bi-person-badge me-2"></i> Point of Contact (POC)</h6>
    </div>

    <!-- POC Designation -->
    <div class="col-md-3">
        <label for="point_of_contact" class="form-label text-white-50 fw-semibold">Designation / Role</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('point_of_contact') is-invalid @enderror" id="point_of_contact" name="point_of_contact" value="{{ old('point_of_contact', $vendor->point_of_contact) }}" placeholder="e.g. Logistics Manager">
        @error('point_of_contact')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- POC Name -->
    <div class="col-md-3">
        <label for="person_name" class="form-label text-white-50 fw-semibold">Contact Person Name</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('person_name') is-invalid @enderror" id="person_name" name="person_name" value="{{ old('person_name', $vendor->person_name) }}" placeholder="e.g. John Doe">
        @error('person_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- POC Mobile -->
    <div class="col-md-3">
        <label for="person_mobile" class="form-label text-white-50 fw-semibold">Mobile Number</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('person_mobile') is-invalid @enderror" id="person_mobile" name="person_mobile" value="{{ old('person_mobile', $vendor->person_mobile) }}" placeholder="e.g. 9820012345">
        @error('person_mobile')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- POC Email -->
    <div class="col-md-3">
        <label for="person_email" class="form-label text-white-50 fw-semibold">Personal Email Address</label>
        <input type="email" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('person_email') is-invalid @enderror" id="person_email" name="person_email" value="{{ old('person_email', $vendor->person_email) }}" placeholder="e.g. john.doe@reliance.com">
        @error('person_email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- Section 3: Banking details -->
<div class="row g-3">
    <div class="col-12 border-bottom border-secondary border-opacity-30 pb-2">
        <h6 class="text-warning fw-bold mb-0"><i class="bi bi-credit-card me-2"></i> Bank Settlement Accounts</h6>
    </div>

    <!-- Bank Name -->
    <div class="col-md-4">
        <label for="bank_name" class="form-label text-white-50 fw-semibold">Bank Name</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('bank_name') is-invalid @enderror" id="bank_name" name="bank_name" value="{{ old('bank_name', $vendor->bank_name) }}" placeholder="e.g. State Bank of India">
        @error('bank_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Branch -->
    <div class="col-md-4">
        <label for="branch" class="form-label text-white-50 fw-semibold">Branch Location</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('branch') is-invalid @enderror" id="branch" name="branch" value="{{ old('branch', $vendor->branch) }}" placeholder="e.g. Nariman Point Branch">
        @error('branch')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Account Type -->
    <div class="col-md-4">
        <label for="account_type" class="form-label text-white-50 fw-semibold">Account Type</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('account_type') is-invalid @enderror" id="account_type" name="account_type" value="{{ old('account_type', $vendor->account_type) }}" placeholder="e.g. Current, Savings">
        @error('account_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Account Number -->
    <div class="col-md-6">
        <label for="account_number" class="form-label text-white-50 fw-semibold">Settlement Account Number</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('account_number') is-invalid @enderror" id="account_number" name="account_number" value="{{ old('account_number', $vendor->account_number) }}" placeholder="e.g. 30891209345">
        @error('account_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- IFSC Code -->
    <div class="col-md-6">
        <label for="ifsc_code" class="form-label text-white-50 fw-semibold">Bank IFSC Route Code</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('ifsc_code') is-invalid @enderror" id="ifsc_code" name="ifsc_code" value="{{ old('ifsc_code', $vendor->ifsc_code) }}" placeholder="e.g. SBIN0000213">
        @error('ifsc_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
