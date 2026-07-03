<!-- Section 1: Inward Receipt Header Info -->
<div class="row g-3 mb-4">
    <div class="col-12 border-bottom border-secondary border-opacity-30 pb-2">
        <h6 class="text-primary fw-bold mb-0"><i class="bi bi-file-earmark-medical me-2"></i> Inward Receipt Header</h6>
    </div>

    <!-- Inward Purpose -->
    <div class="col-md-3">
        <label for="inward_purpose" class="form-label text-white-50 fw-semibold">Inward Purpose <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('inward_purpose') is-invalid @enderror" id="inward_purpose" name="inward_purpose" required onchange="toggleVehicleField()">
            <option value="Stock" {{ old('inward_purpose', $inward->inward_purpose) === 'Stock' ? 'selected' : '' }}>Stock</option>
            <option value="Specific" {{ old('inward_purpose', $inward->inward_purpose) === 'Specific' ? 'selected' : '' }}>Specific (For Vehicle)</option>
        </select>
        @error('inward_purpose')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Vendor -->
    <div class="col-md-5">
        <label for="vendor_id" class="form-label text-white-50 fw-semibold">Vendor <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('vendor_id') is-invalid @enderror" id="vendor_id" name="vendor_id" required>
            <option value="" disabled {{ old('vendor_id', $inward->vendor_id) ? '' : 'selected' }}>Select Vendor</option>
            @foreach($vendors as $vendor)
                <option value="{{ $vendor->id }}" {{ old('vendor_id', $inward->vendor_id) == $vendor->id ? 'selected' : '' }}>
                    {{ $vendor->company_name }} ({{ $vendor->vendor_for }})
                </option>
            @endforeach
        </select>
        @error('vendor_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Vehicle (Dynamic Visibility) -->
    <div class="col-md-4" id="vehicle_container" style="display: none;">
        <label for="vehicle_id" class="form-label text-white-50 fw-semibold">Associated Vehicle <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('vehicle_id') is-invalid @enderror" id="vehicle_id" name="vehicle_id">
            <option value="" disabled {{ old('vehicle_id', $inward->vehicle_id) ? '' : 'selected' }}>Select Vehicle</option>
            @foreach($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}" {{ old('vehicle_id', $inward->vehicle_id) == $vehicle->id ? 'selected' : '' }}>
                    {{ $vehicle->registration_no }} - {{ $vehicle->customer->customer_name }}
                </option>
            @endforeach
        </select>
        @error('vehicle_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Bill No -->
    <div class="col-md-3">
        <label for="bill_no" class="form-label text-white-50 fw-semibold">Bill Number <span class="text-danger">*</span></label>
        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('bill_no') is-invalid @enderror" id="bill_no" name="bill_no" value="{{ old('bill_no', $inward->bill_no) }}" placeholder="e.g. BILL-98234" required>
        @error('bill_no')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Bill Date -->
    <div class="col-md-3">
        <label for="bill_date" class="form-label text-white-50 fw-semibold">Bill Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('bill_date') is-invalid @enderror" id="bill_date" name="bill_date" value="{{ old('bill_date', $inward->bill_date ? \Carbon\Carbon::parse($inward->bill_date)->format('Y-m-d') : '') }}" required>
        @error('bill_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Inward Date -->
    <div class="col-md-3">
        <label for="inward_date" class="form-label text-white-50 fw-semibold">Inward Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('inward_date') is-invalid @enderror" id="inward_date" name="inward_date" value="{{ old('inward_date', $inward->inward_date ? \Carbon\Carbon::parse($inward->inward_date)->format('Y-m-d') : date('Y-m-d')) }}" required>
        @error('inward_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-3">
        <label for="status" class="form-label text-white-50 fw-semibold">Status <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="Active" {{ old('status', $inward->status) === 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $inward->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Remarks -->
    <div class="col-md-12">
        <label for="remarks" class="form-label text-white-50 fw-semibold">Remarks / Notes</label>
        <textarea class="form-control bg-dark text-white border-secondary shadow-none-focus @error('remarks') is-invalid @enderror" id="remarks" name="remarks" rows="2" placeholder="Describe receipt, transport terms or notes...">{{ old('remarks', $inward->remarks) }}</textarea>
        @error('remarks')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- Section 2: Items Grid Layout -->
<div class="row mb-4">
    <div class="col-12 border-bottom border-secondary border-opacity-30 pb-2 mb-3 d-flex justify-content-between align-items-center">
        <h6 class="text-warning fw-bold mb-0"><i class="bi bi-box-seam me-2"></i> Inward Receipt Items Grid</h6>
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5" onclick="addItemRow()">
            <i class="bi bi-plus-circle-fill me-1"></i> Add Row
        </button>
    </div>

    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle" id="itemsTable">
                <thead>
                    <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                        <th style="min-width: 200px;">Item Master <span class="text-danger">*</span></th>
                        <th style="width: 100px;">Type</th>
                        <th style="width: 100px;">Item Code</th>
                        <th style="width: 120px;">Brand</th>
                        <th style="width: 90px;">Quantity <span class="text-danger">*</span></th>
                        <th style="width: 110px;">MRP <span class="text-danger">*</span></th>
                        <th style="width: 110px;">Purchase Rate <span class="text-danger">*</span></th>
                        <th style="width: 120px;">Purchase Value</th>
                        <th style="width: 50px;" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="border-secondary">
                    <!-- Populated dynamically via JS -->
                </tbody>
                <tfoot>
                    <tr class="border-top border-secondary fw-bold text-white fs-6">
                        <td colspan="7" class="text-end py-3 pe-4">Grand Total (INR):</td>
                        <td id="grandTotalDisplay" class="py-3 text-warning">0.00</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @error('items')
            <div class="text-danger mt-1 small"><i class="bi bi-exclamation-triangle-fill"></i> {{ $message }}</div>
        @enderror
    </div>
</div>

<!-- AJAX Dynamic Item Loader & Recalculator JS Script -->
<script>
    let rowIndex = 0;

    function toggleVehicleField() {
        const purposeSelect = document.getElementById('inward_purpose');
        const container = document.getElementById('vehicle_container');
        const vehicleSelect = document.getElementById('vehicle_id');
        
        if (purposeSelect.value === 'Specific') {
            container.style.display = 'block';
            vehicleSelect.setAttribute('required', 'required');
        } else {
            container.style.display = 'none';
            vehicleSelect.removeAttribute('required');
            vehicleSelect.value = '';
        }
    }

    function calculateValues(rowId) {
        const qtyInput = document.getElementById(`qty_${rowId}`);
        const rateInput = document.getElementById(`rate_${rowId}`);
        const valInput = document.getElementById(`val_${rowId}`);

        const quantity = parseFloat(qtyInput.value) || 0;
        const purchaseRate = parseFloat(rateInput.value) || 0;
        
        const purchaseValue = quantity * purchaseRate;
        valInput.value = purchaseValue.toFixed(2);

        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        const valInputs = document.querySelectorAll('.purchase-value-field');
        let grandTotal = 0;
        valInputs.forEach(input => {
            grandTotal += parseFloat(input.value) || 0;
        });
        document.getElementById('grandTotalDisplay').innerText = grandTotal.toFixed(2);
    }

    function removeRow(button) {
        const row = button.closest('tr');
        row.remove();
        calculateGrandTotal();
    }

    // AJAX details loader
    function fetchItemDetails(rowId, itemId) {
        const typeInput = document.getElementById(`type_${rowId}`);
        const codeInput = document.getElementById(`code_${rowId}`);
        const brandInput = document.getElementById(`brand_${rowId}`);
        const selectEl = document.getElementById(`select_${rowId}`);

        if (!itemId) {
            typeInput.value = '';
            codeInput.value = '';
            brandInput.value = '';
            return;
        }

        // Check for duplicate item selection
        let isDuplicate = false;
        const selects = document.querySelectorAll('#itemsTable tbody select');
        selects.forEach(sel => {
            if (sel.id !== `select_${rowId}` && sel.value === itemId) {
                isDuplicate = true;
            }
        });

        if (isDuplicate) {
            alert('Duplicate Selection: This item has already been selected in another row.');
            selectEl.value = '';
            typeInput.value = '';
            codeInput.value = '';
            brandInput.value = '';
            return;
        }

        // Fetch details via AJAX API
        fetch(`{{ route('admin.inwards.get-item-details') }}?item_id=${itemId}`)
            .then(response => response.json())
            .then(data => {
                if (data) {
                    typeInput.value = data.type || 'N/A';
                    codeInput.value = data.item_code || 'N/A';
                    brandInput.value = data.brand || 'N/A';
                }
            })
            .catch(error => {
                console.error('Error fetching item details:', error);
                alert('Error retrieving item metadata details.');
            });
    }

    function addItemRow(selectedItemId = '', type = '', code = '', brand = '', quantity = '', mrp = '', purchaseRate = '', purchaseValue = '0.00') {
        const tbody = document.querySelector('#itemsTable tbody');
        const currentId = rowIndex++;

        let options = '<option value="" disabled selected>Select Item</option>';
        @foreach($items as $item)
            options += `<option value="{{ $item->id }}">{{ $item->item_name }} ({{ $item->item_code }})</option>`;
        @endforeach

        const rowHtml = `
            <tr id="row_${currentId}" class="border-bottom border-secondary border-opacity-50">
                <td>
                    <select class="form-select bg-dark text-white border-secondary shadow-none-focus item-selector" id="select_${currentId}" name="items[${currentId}][item_id]" required onchange="fetchItemDetails(${currentId}, this.value)">
                        ${options}
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control bg-secondary bg-opacity-10 text-white-50 border-0 shadow-none" id="type_${currentId}" value="${type}" readonly style="font-size: 0.85rem;">
                </td>
                <td>
                    <input type="text" class="form-control bg-secondary bg-opacity-10 text-white-50 border-0 shadow-none fw-mono" id="code_${currentId}" value="${code}" readonly style="font-size: 0.85rem;">
                </td>
                <td>
                    <input type="text" class="form-control bg-secondary bg-opacity-10 text-white-50 border-0 shadow-none" id="brand_${currentId}" value="${brand}" readonly style="font-size: 0.85rem;">
                </td>
                <td>
                    <input type="number" class="form-control bg-dark text-white border-secondary shadow-none-focus qty-field" id="qty_${currentId}" name="items[${currentId}][quantity]" value="${quantity}" min="1" step="1" required oninput="calculateValues(${currentId})">
                </td>
                <td>
                    <input type="number" class="form-control bg-dark text-white border-secondary shadow-none-focus mrp-field" id="mrp_${currentId}" name="items[${currentId}][mrp]" value="${mrp}" min="0.01" step="0.01" required>
                </td>
                <td>
                    <input type="number" class="form-control bg-dark text-white border-secondary shadow-none-focus rate-field" id="rate_${currentId}" name="items[${currentId}][purchase_rate]" value="${purchaseRate}" min="0.01" step="0.01" required oninput="calculateValues(${currentId})">
                </td>
                <td>
                    <input type="text" class="form-control bg-transparent text-white border-0 shadow-none fw-semibold purchase-value-field fw-mono text-warning" id="val_${currentId}" value="${purchaseValue}" readonly>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger border-danger border-opacity-25 text-danger hover-bg-danger btn-sm rounded-circle p-1.5" onclick="removeRow(this)">
                        <i class="bi bi-trash3-fill"></i>
                    </button>
                </td>
            </tr>
        `;

        tbody.insertAdjacentHTML('beforeend', rowHtml);

        // Pre-select item if ID is provided
        if (selectedItemId) {
            const selectEl = tbody.querySelector(`#row_${currentId} select`);
            selectEl.value = selectedItemId;
        }

        calculateGrandTotal();
    }

    // Initialize rows
    document.addEventListener("DOMContentLoaded", function() {
        toggleVehicleField();

        @if(old('items'))
            @foreach(old('items') as $oldIndex => $oldRow)
                @php
                    $item = \App\Models\Item::find($oldRow['item_id']);
                @endphp
                addItemRow(
                    "{{ $oldRow['item_id'] ?? '' }}",
                    "{{ $item ? $item->type : '' }}",
                    "{{ $item ? $item->item_code : '' }}",
                    "{{ $item ? $item->brand : '' }}",
                    "{{ $oldRow['quantity'] ?? '' }}",
                    "{{ $oldRow['mrp'] ?? '' }}",
                    "{{ $oldRow['purchase_rate'] ?? '' }}",
                    "{{ number_format(($oldRow['quantity'] ?? 0) * ($oldRow['purchase_rate'] ?? 0), 2, '.', '') }}"
                );
            @endforeach
        @elseif($inward->items->isNotEmpty())
            @foreach($inward->items as $row)
                addItemRow(
                    "{{ $row->item_id }}",
                    "{{ $row->item->type }}",
                    "{{ $row->item->item_code }}",
                    "{{ $row->item->brand }}",
                    "{{ $row->quantity }}",
                    "{{ $row->mrp }}",
                    "{{ $row->purchase_rate }}",
                    "{{ number_format($row->purchase_value, 2, '.', '') }}"
                );
            @endforeach
        @else
            // Add initial empty row
            addItemRow();
        @endif

        calculateGrandTotal();
    });
</script>
