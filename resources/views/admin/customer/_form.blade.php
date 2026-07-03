<!-- Section 1: Customer Profile -->
<div class="row g-3 mb-4">
    <div class="col-12 border-bottom border-secondary border-opacity-30 pb-2">
        <h6 class="text-primary fw-bold mb-0"><i class="bi bi-person-circle me-2"></i> Profile Information</h6>
    </div>

    <!-- Customer Type -->
    <div class="col-md-6">
        <label for="customer_type" class="form-label text-white-50 fw-semibold">Customer Type <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('customer_type') is-invalid @enderror" id="customer_type" name="customer_type" required onchange="toggleCompanyField()">
            <option value="Individual" {{ old('customer_type', $customer->customer_type) === 'Individual' ? 'selected' : '' }}>Individual</option>
            <option value="Corporate" {{ old('customer_type', $customer->customer_type) === 'Corporate' ? 'selected' : '' }}>Corporate</option>
        </select>
        @error('customer_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Customer Name -->
    <div class="col-md-6">
        <label for="customer_name" class="form-label text-white-50 fw-semibold">Customer Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name', $customer->customer_name) }}" placeholder="e.g. John Doe" required>
        @error('customer_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Company Name (Show/Hide conditionally) -->
    <div class="col-md-12" id="company_name_container" style="display: none;">
        <label for="company_name" class="form-label text-white-50 fw-semibold">Company Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name', $customer->company_name) }}" placeholder="e.g. Acme Corporation">
        @error('company_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Mobile No -->
    <div class="col-md-6">
        <label for="mobile_no" class="form-label text-white-50 fw-semibold">Mobile Number <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('mobile_no') is-invalid @enderror" id="mobile_no" name="mobile_no" value="{{ old('mobile_no', $customer->mobile_no) }}" placeholder="e.g. 9876543210" required>
        @error('mobile_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Alternate Mobile No -->
    <div class="col-md-6">
        <label for="alternate_mobile_no" class="form-label text-white-50 fw-semibold">Alternate Mobile Number</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('alternate_mobile_no') is-invalid @enderror" id="alternate_mobile_no" name="alternate_mobile_no" value="{{ old('alternate_mobile_no', $customer->alternate_mobile_no) }}" placeholder="e.g. 9820012345">
        @error('alternate_mobile_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Email -->
    <div class="col-md-6">
        <label for="email" class="form-label text-white-50 fw-semibold">Email Address</label>
        <input type="email" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $customer->email) }}" placeholder="e.g. john@example.com">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- GST No -->
    <div class="col-md-6">
        <label for="gst_no" class="form-label text-white-50 fw-semibold">GST Registration No</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('gst_no') is-invalid @enderror" id="gst_no" name="gst_no" value="{{ old('gst_no', $customer->gst_no) }}" placeholder="e.g. 27AAACR1209D1Z4">
        @error('gst_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-12">
        <label for="status" class="form-label text-white-50 fw-semibold">Status <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="Active" {{ old('status', $customer->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $customer->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- Section 2: Address details -->
<div class="row g-3">
    <div class="col-12 border-bottom border-secondary border-opacity-30 pb-2">
        <h6 class="text-info fw-bold mb-0"><i class="bi bi-geo-alt me-2"></i> Address Details</h6>
    </div>

    <!-- Address -->
    <div class="col-md-12">
        <label for="address" class="form-label text-white-50 fw-semibold">Address Line <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $customer->address) }}" placeholder="e.g. Flat 101, Park Avenue" required>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- City -->
    <div class="col-md-4">
        <label for="city" class="form-label text-white-50 fw-semibold">City <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $customer->city) }}" placeholder="e.g. Mumbai" required>
        @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- State -->
    <div class="col-md-4">
        <label for="state" class="form-label text-white-50 fw-semibold">State <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('state') is-invalid @enderror" id="state" name="state" value="{{ old('state', $customer->state) }}" placeholder="e.g. Maharashtra" required>
        @error('state')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Pincode -->
    <div class="col-md-4">
        <label for="pincode" class="form-label text-white-50 fw-semibold">Pincode <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('pincode') is-invalid @enderror" id="pincode" name="pincode" value="{{ old('pincode', $customer->pincode) }}" placeholder="e.g. 400001" required>
        @error('pincode')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<script>
    function toggleCompanyField() {
        const typeSelect = document.getElementById('customer_type');
        const container = document.getElementById('company_name_container');
        const companyInput = document.getElementById('company_name');
        
        if (typeSelect.value === 'Corporate') {
            container.style.display = 'block';
            companyInput.setAttribute('required', 'required');
        } else {
            container.style.display = 'none';
            companyInput.removeAttribute('required');
            companyInput.value = '';
        }
    }
    
    // Run on load
    document.addEventListener("DOMContentLoaded", function() {
        toggleCompanyField();
    });
</script>
