<!-- Section 1: Ownership & Brand Association -->
<div class="row g-3 mb-4">
    <div class="col-12 border-bottom border-secondary border-opacity-30 pb-2">
        <h6 class="text-primary fw-bold mb-0"><i class="bi bi-person-badge me-2"></i> Owner & Brand Selection</h6>
    </div>

    <!-- Customer -->
    <div class="col-md-6">
        <label for="customer_id" class="form-label text-white-50 fw-semibold">Customer / Owner <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
            <option value="" disabled {{ old('customer_id', $vehicle->customer_id) ? '' : 'selected' }}>Select Owner</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}" {{ old('customer_id', $vehicle->customer_id) == $customer->id ? 'selected' : '' }}>
                    {{ $customer->customer_name }} @if($customer->company_name) ({{ $customer->company_name }}) @endif - {{ $customer->mobile_no }}
                </option>
            @endforeach
        </select>
        @error('customer_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Car Company -->
    <div class="col-md-6">
        <label for="car_company_id" class="form-label text-white-50 fw-semibold">Car Brand / Company <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('car_company_id') is-invalid @enderror" id="car_company_id" name="car_company_id" required>
            <option value="" disabled {{ old('car_company_id', $vehicle->car_company_id) ? '' : 'selected' }}>Select Brand</option>
            @foreach($companies as $company)
                <option value="{{ $company->id }}" {{ old('car_company_id', $vehicle->car_company_id) == $company->id ? 'selected' : '' }}>{{ $company->company_name }}</option>
            @endforeach
        </select>
        @error('car_company_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Car Model (Dynamic Dropdown) -->
    <div class="col-md-6">
        <label for="car_model_id" class="form-label text-white-50 fw-semibold">Car Model <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('car_model_id') is-invalid @enderror" id="car_model_id" name="car_model_id" required>
            <option value="" disabled {{ old('car_model_id', $vehicle->car_model_id) ? '' : 'selected' }}>Select Model</option>
            @foreach($models as $model)
                <option value="{{ $model->id }}" {{ old('car_model_id', $vehicle->car_model_id) == $model->id ? 'selected' : '' }}>{{ $model->model_name }}</option>
            @endforeach
        </select>
        @error('car_model_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Car Sub Model (Dynamic Dropdown) -->
    <div class="col-md-6">
        <label for="car_sub_model_id" class="form-label text-white-50 fw-semibold">Car Sub Model / Trim <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('car_sub_model_id') is-invalid @enderror" id="car_sub_model_id" name="car_sub_model_id" required>
            <option value="" disabled {{ old('car_sub_model_id', $vehicle->car_sub_model_id) ? '' : 'selected' }}>Select Sub Model</option>
            @foreach($subModels as $sub)
                <option value="{{ $sub->id }}" {{ old('car_sub_model_id', $vehicle->car_sub_model_id) == $sub->id ? 'selected' : '' }}>
                    {{ $sub->sub_model_name }} ({{ $sub->fuel_type }} &bull; {{ $sub->transmission }} @if($sub->variant) &bull; {{ $sub->variant }} @endif)
                </option>
            @endforeach
        </select>
        @error('car_sub_model_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- Section 2: Technical Specifications & Identifiers -->
<div class="row g-3 mb-4">
    <div class="col-12 border-bottom border-secondary border-opacity-30 pb-2">
        <h6 class="text-info fw-bold mb-0"><i class="bi bi-tools me-2"></i> Registration & Technical Identifiers</h6>
    </div>

    <!-- Registration No -->
    <div class="col-md-4">
        <label for="registration_no" class="form-label text-white-50 fw-semibold">Registration Number <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('registration_no') is-invalid @enderror" id="registration_no" name="registration_no" value="{{ old('registration_no', $vehicle->registration_no) }}" placeholder="e.g. MH12AB1234" required>
        @error('registration_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Engine No -->
    <div class="col-md-4">
        <label for="engine_no" class="form-label text-white-50 fw-semibold">Engine Number <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('engine_no') is-invalid @enderror" id="engine_no" name="engine_no" value="{{ old('engine_no', $vehicle->engine_no) }}" placeholder="e.g. ENG987654" required>
        @error('engine_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Chassis No -->
    <div class="col-md-4">
        <label for="chassis_no" class="form-label text-white-50 fw-semibold">Chassis Number (VIN) <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('chassis_no') is-invalid @enderror" id="chassis_no" name="chassis_no" value="{{ old('chassis_no', $vehicle->chassis_no) }}" placeholder="e.g. CHA1234567890" required>
        @error('chassis_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Color -->
    <div class="col-md-3">
        <label for="vehicle_color" class="form-label text-white-50 fw-semibold">Vehicle Color <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('vehicle_color') is-invalid @enderror" id="vehicle_color" name="vehicle_color" value="{{ old('vehicle_color', $vehicle->vehicle_color) }}" placeholder="e.g. Metallic Black" required>
        @error('vehicle_color')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Manufacturing Year -->
    <div class="col-md-3">
        <label for="manufacturing_year" class="form-label text-white-50 fw-semibold">Manufacturing Year <span class="text-danger">*</span></label>
        <input type="number" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('manufacturing_year') is-invalid @enderror" id="manufacturing_year" name="manufacturing_year" value="{{ old('manufacturing_year', $vehicle->manufacturing_year ?: date('Y')) }}" min="1900" max="{{ date('Y') + 1 }}" required>
        @error('manufacturing_year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Fuel Type -->
    <div class="col-md-3">
        <label for="fuel_type" class="form-label text-white-50 fw-semibold">Fuel Type <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('fuel_type') is-invalid @enderror" id="fuel_type" name="fuel_type" required>
            <option value="" disabled {{ old('fuel_type', $vehicle->fuel_type) ? '' : 'selected' }}>Select Fuel</option>
            @foreach(['Petrol', 'Diesel', 'EV', 'CNG', 'Hybrid'] as $fuel)
                <option value="{{ $fuel }}" {{ old('fuel_type', $vehicle->fuel_type) === $fuel ? 'selected' : '' }}>{{ $fuel }}</option>
            @endforeach
        </select>
        @error('fuel_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Transmission -->
    <div class="col-md-3">
        <label for="transmission" class="form-label text-white-50 fw-semibold">Transmission <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('transmission') is-invalid @enderror" id="transmission" name="transmission" required>
            <option value="" disabled {{ old('transmission', $vehicle->transmission) ? '' : 'selected' }}>Select Transmission</option>
            @foreach(['Manual', 'Automatic'] as $trans)
                <option value="{{ $trans }}" {{ old('transmission', $vehicle->transmission) === $trans ? 'selected' : '' }}>{{ $trans }}</option>
            @endforeach
        </select>
        @error('transmission')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- RC Number -->
    <div class="col-md-4">
        <label for="rc_number" class="form-label text-white-50 fw-semibold">RC Book / Card Number <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('rc_number') is-invalid @enderror" id="rc_number" name="rc_number" value="{{ old('rc_number', $vehicle->rc_number) }}" placeholder="e.g. RC98765432" required>
        @error('rc_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Registration Date -->
    <div class="col-md-4">
        <label for="registration_date" class="form-label text-white-50 fw-semibold">Registration Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('registration_date') is-invalid @enderror" id="registration_date" name="registration_date" value="{{ old('registration_date', $vehicle->registration_date ? \Carbon\Carbon::parse($vehicle->registration_date)->format('Y-m-d') : '') }}" required>
        @error('registration_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-4">
        <label for="status" class="form-label text-white-50 fw-semibold">Status <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="Active" {{ old('status', $vehicle->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $vehicle->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- Section 3: Insurance Cover Policy details -->
<div class="row g-3 mb-4">
    <div class="col-12 border-bottom border-secondary border-opacity-30 pb-2">
        <h6 class="text-warning fw-bold mb-0"><i class="bi bi-shield-check me-2"></i> Insurance Policy Parameters</h6>
    </div>

    <!-- Insurance Company -->
    <div class="col-md-4">
        <label for="insurance_company" class="form-label text-white-50 fw-semibold">Insurance Company</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('insurance_company') is-invalid @enderror" id="insurance_company" name="insurance_company" value="{{ old('insurance_company', $vehicle->insurance_company) }}" placeholder="e.g. HDFC Ergo General Insurance">
        @error('insurance_company')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Policy Number -->
    <div class="col-md-4">
        <label for="insurance_policy_no" class="form-label text-white-50 fw-semibold">Policy Certificate No</label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('insurance_policy_no') is-invalid @enderror" id="insurance_policy_no" name="insurance_policy_no" value="{{ old('insurance_policy_no', $vehicle->insurance_policy_no) }}" placeholder="e.g. POL98761234">
        @error('insurance_policy_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Expiry Date -->
    <div class="col-md-4">
        <label for="insurance_expiry_date" class="form-label text-white-50 fw-semibold">Insurance Expiry Date</label>
        <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('insurance_expiry_date') is-invalid @enderror" id="insurance_expiry_date" name="insurance_expiry_date" value="{{ old('insurance_expiry_date', $vehicle->insurance_expiry_date ? \Carbon\Carbon::parse($vehicle->insurance_expiry_date)->format('Y-m-d') : '') }}">
        @error('insurance_expiry_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- AJAX Dynamic Dependent Dropdowns Script -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const companySelect = document.getElementById('car_company_id');
        const modelSelect = document.getElementById('car_model_id');
        const subModelSelect = document.getElementById('car_sub_model_id');

        // On company select change
        companySelect.addEventListener('change', function() {
            const companyId = this.value;
            
            // Clear children selectors
            modelSelect.innerHTML = '<option value="" disabled selected>Loading models...</option>';
            subModelSelect.innerHTML = '<option value="" disabled selected>Select Sub Model</option>';

            if (!companyId) return;

            // Fetch models
            fetch(`{{ route('admin.vehicles.get-models') }}?car_company_id=${companyId}`)
                .then(response => response.json())
                .then(data => {
                    modelSelect.innerHTML = '<option value="" disabled selected>Select Model</option>';
                    data.forEach(model => {
                        modelSelect.innerHTML += `<option value="${model.id}">${model.model_name}</option>`;
                    });
                })
                .catch(error => {
                    console.error('Error fetching models:', error);
                    modelSelect.innerHTML = '<option value="" disabled selected>Error loading models</option>';
                });
        });

        // On model select change
        modelSelect.addEventListener('change', function() {
            const modelId = this.value;
            
            // Clear child selector
            subModelSelect.innerHTML = '<option value="" disabled selected>Loading sub models...</option>';

            if (!modelId) return;

            // Fetch sub models
            fetch(`{{ route('admin.vehicles.get-sub-models') }}?car_model_id=${modelId}`)
                .then(response => response.json())
                .then(data => {
                    subModelSelect.innerHTML = '<option value="" disabled selected>Select Sub Model</option>';
                    data.forEach(sub => {
                        let variantText = sub.variant ? ` &bull; ${sub.variant}` : '';
                        subModelSelect.innerHTML += `<option value="${sub.id}">${sub.sub_model_name} (${sub.fuel_type} &bull; ${sub.transmission}${variantText})</option>`;
                    });
                })
                .catch(error => {
                    console.error('Error fetching sub-models:', error);
                    subModelSelect.innerHTML = '<option value="" disabled selected>Error loading sub-models</option>';
                });
        });
    });
</script>
