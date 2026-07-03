<!-- Retain Job Card Link -->
<input type="hidden" name="job_card_id" value="{{ old('job_card_id', $quotation->job_card_id) }}">

<div class="row g-3 mb-4">
    <!-- Quotation Date -->
    <div class="col-md-3">
        <label for="quotation_date" class="form-label text-white-50 fw-semibold">Quotation Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('quotation_date') is-invalid @enderror" id="quotation_date" name="quotation_date" value="{{ old('quotation_date', $quotation->quotation_date ? \Carbon\Carbon::parse($quotation->quotation_date)->format('Y-m-d') : date('Y-m-d')) }}" required>
        @error('quotation_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Valid Until Date -->
    <div class="col-md-3">
        <label for="valid_until" class="form-label text-white-50 fw-semibold">Validity Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('valid_until') is-invalid @enderror" id="valid_until" name="valid_until" value="{{ old('valid_until', $quotation->valid_until ? \Carbon\Carbon::parse($quotation->valid_until)->format('Y-m-d') : date('Y-m-d', strtotime('+7 days'))) }}" required>
        @error('valid_until')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Status -->
    <div class="col-md-3">
        <label for="status" class="form-label text-white-50 fw-semibold">Status <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('status') is-invalid @enderror" id="status" name="status" required>
            <option value="Draft" {{ old('status', $quotation->status) === 'Draft' ? 'selected' : '' }}>Draft</option>
            <option value="Pending Approval" {{ old('status', $quotation->status) === 'Pending Approval' || !$quotation->exists ? 'selected' : '' }}>Pending Approval</option>
            <option value="Approved" {{ old('status', $quotation->status) === 'Approved' ? 'selected' : '' }}>Approved</option>
            <option value="Rejected" {{ old('status', $quotation->status) === 'Rejected' ? 'selected' : '' }}>Rejected</option>
            <option value="Converted to Invoice" {{ old('status', $quotation->status) === 'Converted to Invoice' ? 'selected' : '' }}>Converted to Invoice</option>
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Linked Job Card Reference Info -->
    @if($quotation->job_card_id)
        <div class="col-md-3">
            <label class="form-label text-white-50 fw-semibold">Linked Job Card</label>
            <input type="text" class="form-control bg-dark text-info border-secondary fw-semibold fw-mono" value="{{ $quotation->jobCard->job_card_no ?? 'JC-Linked' }}" readonly>
        </div>
    @endif
</div>

<div class="row g-3 mb-4">
    <!-- Customer Selection -->
    <div class="col-md-6">
        <label for="customer_id" class="form-label text-white-50 fw-semibold">Customer <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
            <option value="" disabled selected>Select Customer</option>
            @foreach($customers as $cust)
                <option value="{{ $cust->id }}" {{ old('customer_id', $quotation->customer_id) == $cust->id ? 'selected' : '' }}>{{ $cust->customer_name }}</option>
            @endforeach
        </select>
        @error('customer_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Vehicle Selection -->
    <div class="col-md-6">
        <label for="vehicle_id" class="form-label text-white-50 fw-semibold">Vehicle Registration <span class="text-danger">*</span></label>
        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('vehicle_id') is-invalid @enderror" id="vehicle_id" name="vehicle_id" required>
            <option value="" disabled selected>Select Customer First</option>
            @if($quotation->exists || $quotation->job_card_id)
                @foreach($vehicles as $veh)
                    @if($veh->customer_id == $quotation->customer_id)
                        <option value="{{ $veh->id }}" {{ old('vehicle_id', $quotation->vehicle_id) == $veh->id ? 'selected' : '' }}>{{ $veh->registration_no }}</option>
                    @endif
                @endforeach
            @endif
        </select>
        @error('vehicle_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Complaints -->
    <div class="col-12">
        <label for="complaints" class="form-label text-white-50 fw-semibold">Complaints / Repair Scope Summary <span class="text-danger">*</span></label>
        <textarea class="form-control bg-dark text-white border-secondary shadow-none-focus @error('complaints') is-invalid @enderror" id="complaints" name="complaints" rows="3" placeholder="Summary of scope of repair works..." required>{{ old('complaints', $quotation->complaints) }}</textarea>
        @error('complaints')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- ================= LABOUR SECTION ================= -->
<div class="border-top border-secondary border-opacity-30 pt-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-warning fw-bold mb-0"><i class="bi bi-person-fill-gear me-2"></i> Labour Services / Service Operations</h5>
        <button type="button" id="add-labour-row" class="btn btn-outline-warning btn-sm rounded-pill px-3 py-1.5 d-flex align-items-center gap-1">
            <i class="bi bi-plus-circle"></i> Add Labour Operation
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle" id="labour-table">
            <thead>
                <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                    <th style="width: 45%;">Labour Operation / Service <span class="text-danger">*</span></th>
                    <th style="width: 20%;" class="text-end">Labour Charge (Fixed) <span class="text-danger">*</span></th>
                    <th style="width: 15%;" class="text-end">Discount (INR)</th>
                    <th style="width: 10%;" class="text-end">GST %</th>
                    <th style="width: 12%;" class="text-end">Amount</th>
                    <th style="width: 4%;" class="text-center"></th>
                </tr>
            </thead>
            <tbody class="border-secondary">
                @php $labourIndex = 0; @endphp
                @if(old('labours', $quotation->labours))
                    @foreach(old('labours', $quotation->labours) as $index => $labRow)
                        @php 
                            $rowObj = is_array($labRow) ? (object)$labRow : $labRow;
                        @endphp
                        <tr class="labour-row">
                            <td>
                                <select name="labours[{{ $index }}][work_master_id]" class="form-select bg-dark text-white border-secondary shadow-none-focus work-select" required>
                                    <option value="" disabled selected>Select Labour</option>
                                    @foreach($workMasters as $work)
                                        <option value="{{ $work->id }}" {{ $rowObj->work_master_id == $work->id ? 'selected' : '' }}>{{ $work->work_name }} ({{ $work->work_code }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="number" name="labours[{{ $index }}][labour_charge]" class="form-control bg-dark text-white border-secondary shadow-none-focus charge-input text-end" value="{{ $rowObj->labour_charge ?? $rowObj->labour_rate }}" min="0.00" step="0.01" required>
                            </td>
                            <td>
                                <input type="number" name="labours[{{ $index }}][discount]" class="form-control bg-dark text-white border-secondary shadow-none-focus discount-input text-end" value="{{ $rowObj->discount ?? 0.00 }}" min="0" step="0.01">
                            </td>
                            <td>
                                <input type="number" name="labours[{{ $index }}][gst_percentage]" class="form-control bg-dark text-white border-secondary shadow-none-focus gst-input text-end" value="{{ $rowObj->gst_percentage ?? 18.00 }}" min="0" max="100" step="0.01">
                            </td>
                            <td class="text-end fw-bold text-white row-total-labour fw-mono py-3">0.00</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-outline-danger border-0 p-1.5 remove-row" title="Remove row"><i class="bi bi-trash-fill"></i></button>
                            </td>
                        </tr>
                        @php $labourIndex = $index + 1; @endphp
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- ================= MATERIAL SECTION ================= -->
<div class="border-top border-secondary border-opacity-30 pt-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center gap-2">
            <h5 class="text-info fw-bold mb-0"><i class="bi bi-box-seam me-2"></i> Materials / Spare Parts</h5>
        </div>
        <div class="d-flex gap-2">
            <button type="button" id="add-material-row" class="btn btn-outline-info btn-sm rounded-pill px-3 py-1.5 d-flex align-items-center gap-1">
                <i class="bi bi-plus-circle"></i> Add Spare Part (Stock)
            </button>
            <button type="button" id="add-external-material-row" class="btn btn-outline-warning btn-sm rounded-pill px-3 py-1.5 d-flex align-items-center gap-1">
                <i class="bi bi-plus-circle-fill"></i> Add External Part (Non-Stock)
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle" id="material-table">
            <thead>
                <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                    <th style="width: 44%;">Spare Part / Material <span class="text-danger">*</span></th>
                    <th style="width: 14%;" class="text-end">Available Stock</th>
                    <th style="width: 12%;" class="text-end">Issue Qty <span class="text-danger">*</span></th>
                    <th style="width: 16%;" class="text-end">Rates (INR) <span class="text-danger">*</span></th>
                    <th style="width: 10%;" class="text-end">Amount</th>
                    <th style="width: 4%;" class="text-center"></th>
                </tr>
            </thead>
            <tbody class="border-secondary">
                @php $itemIndex = 0; @endphp
                @if(old('items', $quotation->items))
                    @foreach(old('items', $quotation->items) as $index => $itemRow)
                        @php 
                            $rowObj = is_array($itemRow) ? (object)$itemRow : $itemRow;
                            $isExt = !empty($rowObj->is_external);
                        @endphp
                        @if($isExt)
                            <tr class="material-row external-part-row">
                                <td>
                                    <input type="hidden" name="items[{{ $index }}][is_external]" value="1">
                                    <input type="text" name="items[{{ $index }}][part_name]" class="form-control bg-dark text-white border-secondary part-name-input" value="{{ $rowObj->part_name }}" placeholder="Part Name (e.g. Brake Pads)" required>
                                    <div class="row g-2 mt-1">
                                        <div class="col-md-3">
                                            <input type="text" name="items[{{ $index }}][brand]" placeholder="Brand" class="form-control bg-dark text-white border-secondary form-control-sm" value="{{ $rowObj->brand }}">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" name="items[{{ $index }}][hsn_code]" placeholder="HSN Code" class="form-control bg-dark text-white border-secondary form-control-sm" value="{{ $rowObj->hsn_code }}">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" name="items[{{ $index }}][vendor_name]" placeholder="Vendor Name" class="form-control bg-dark text-white border-secondary form-control-sm" value="{{ $rowObj->vendor_name }}">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="text" name="items[{{ $index }}][remarks]" placeholder="Remarks" class="form-control bg-dark text-white border-secondary form-control-sm" value="{{ $rowObj->remarks }}">
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end text-white-50 stock-display fw-mono">
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2.5 py-1">External Purchase</span>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][quantity]" class="form-control bg-dark text-white border-secondary shadow-none-focus qty-input text-end" value="{{ $rowObj->quantity }}" min="0.01" step="0.01" required>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][rate]" class="form-control bg-dark text-white border-secondary shadow-none-focus item-rate-input text-end" value="{{ $rowObj->rate }}" min="0.00" step="0.01" placeholder="Selling Rate" required>
                                    <div class="mt-1">
                                        <input type="number" name="items[{{ $index }}][purchase_rate]" placeholder="Purchase Rate" class="form-control bg-dark text-white border-secondary form-control-sm text-end" value="{{ $rowObj->purchase_rate }}" min="0.00" step="0.01" style="font-size: 0.75rem;">
                                    </div>
                                    <div class="mt-1">
                                        <input type="number" name="items[{{ $index }}][gst_percentage]" placeholder="GST %" class="form-control bg-dark text-white border-secondary form-control-sm text-end" value="{{ $rowObj->gst_percentage ?? 18.00 }}" min="0" max="100" step="0.01" style="font-size: 0.75rem;">
                                    </div>
                                </td>
                                <td class="text-end fw-bold text-white row-total-material fw-mono py-3">0.00</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger border-0 p-1.5 remove-row" title="Remove row"><i class="bi bi-trash-fill"></i></button>
                                </td>
                            </tr>
                        @else
                            <tr class="material-row standard-part-row">
                                <td>
                                    <input type="hidden" name="items[{{ $index }}][is_external]" value="0">
                                    <select name="items[{{ $index }}][item_id]" class="form-select bg-dark text-white border-secondary shadow-none-focus item-select" required>
                                        <option value="" disabled>Select Part</option>
                                        @foreach($items as $itm)
                                            <option value="{{ $itm->id }}" {{ $rowObj->item_id == $itm->id ? 'selected' : '' }}>{{ $itm->item_name }} ({{ $itm->item_code }})</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="text-end text-white-50 stock-display fw-mono">0.00</td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][quantity]" class="form-control bg-dark text-white border-secondary shadow-none-focus qty-input text-end" value="{{ $rowObj->quantity }}" min="0.01" step="0.01" required>
                                </td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][rate]" class="form-control bg-dark text-white border-secondary shadow-none-focus item-rate-input text-end" value="{{ $rowObj->rate }}" min="0.01" step="0.01" required>
                                </td>
                                <td class="text-end fw-bold text-white row-total-material fw-mono py-3">0.00</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger border-0 p-1.5 remove-row" title="Remove row"><i class="bi bi-trash-fill"></i></button>
                                </td>
                            </tr>
                        @endif
                        @php $itemIndex = $index + 1; @endphp
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- ================= SUMMARY ESTIMATES PANEL ================= -->
<div class="row mb-4 justify-content-end">
    <div class="col-md-5 col-lg-4">
        <div class="bg-secondary bg-opacity-10 border border-secondary border-opacity-35 p-4 rounded-3 shadow-sm">
            <h6 class="text-white fw-bold mb-3 border-bottom border-secondary border-opacity-30 pb-2"><i class="bi bi-calculator me-2"></i> Estimation Summary</h6>
            
            <div class="d-flex justify-content-between mb-2">
                <span class="text-white-50">Labour Total:</span>
                <span id="summary-labour-total" class="fw-semibold text-white fw-mono">0.00</span>
            </div>
            
            <div class="d-flex justify-content-between mb-2">
                <span class="text-white-50">Parts Total:</span>
                <span id="summary-parts-total" class="fw-semibold text-white fw-mono">0.00</span>
            </div>

            <div class="d-flex justify-content-between mb-2 text-danger">
                <span>Labour Discount (-):</span>
                <span id="summary-discount" class="fw-semibold fw-mono">0.00</span>
            </div>

            <div class="d-flex justify-content-between mb-2 text-success">
                <span>GST (Labour):</span>
                <span id="summary-gst" class="fw-semibold fw-mono">0.00</span>
            </div>

            <hr class="border-secondary border-opacity-30">

            <div class="d-flex justify-content-between align-items-center bg-warning bg-opacity-10 p-3 rounded-3 border border-warning border-opacity-10">
                <span class="fw-bold text-warning">Grand Total (INR):</span>
                <span id="summary-grand-total" class="fw-bold text-warning fs-5 fw-mono">0.00</span>
            </div>
        </div>
    </div>
</div>

<!-- Dynamic Calculations & AJAX Javascript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    let labourRowIndex = {{ $labourIndex }};
    let itemRowIndex = {{ $itemIndex }};

    const labourTableBody = document.querySelector('#labour-table tbody');
    const materialTableBody = document.querySelector('#material-table tbody');

    // Real-Time calculations
    function calculateEstimates() {
        let labourTotal = 0.00;
        let discountTotal = 0.00;
        let gstTotal = 0.00;
        let partsTotal = 0.00;

        // Calculate Labours
        document.querySelectorAll('.labour-row').forEach(row => {
            const charge = parseFloat(row.querySelector('.charge-input').value) || 0;
            const discount = parseFloat(row.querySelector('.discount-input').value) || 0;
            const gstPercent = parseFloat(row.querySelector('.gst-input').value) || 0;

            const baseAmount = charge - discount;
            const gstAmount = (baseAmount * gstPercent) / 100;
            const rowTotal = baseAmount + gstAmount;

            row.querySelector('.row-total-labour').innerText = rowTotal.toFixed(2);

            labourTotal += charge;
            discountTotal += discount;
            gstTotal += gstAmount;
        });

        // Calculate Materials
        document.querySelectorAll('.material-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const rate = parseFloat(row.querySelector('.item-rate-input').value) || 0;
            const rowTotal = qty * rate;

            row.querySelector('.row-total-material').innerText = rowTotal.toFixed(2);
            partsTotal += rowTotal;
        });

        const grandTotal = (labourTotal + partsTotal) - discountTotal + gstTotal;

        document.getElementById('summary-labour-total').innerText = labourTotal.toFixed(2);
        document.getElementById('summary-parts-total').innerText = partsTotal.toFixed(2);
        document.getElementById('summary-discount').innerText = discountTotal.toFixed(2);
        document.getElementById('summary-gst').innerText = gstTotal.toFixed(2);
        document.getElementById('summary-grand-total').innerText = grandTotal.toFixed(2);
    }

    // Customer -> Vehicle dropdown loader
    const customerSelect = document.getElementById('customer_id');
    const vehicleSelect = document.getElementById('vehicle_id');

    customerSelect.addEventListener('change', function() {
        const customerId = this.value;
        vehicleSelect.disabled = true;
        vehicleSelect.innerHTML = '<option value="" disabled selected>Loading registrations...</option>';

        fetch(`{{ route('admin.job-cards.get-vehicle-details') }}?customer_id=${customerId}`)
            .then(res => res.json())
            .then(data => {
                vehicleSelect.innerHTML = '<option value="" disabled selected>Select Vehicle</option>';
                if (data.length > 0) {
                    data.forEach(veh => {
                        vehicleSelect.innerHTML += `<option value="${veh.id}">${veh.registration_no}</option>`;
                    });
                    vehicleSelect.disabled = false;
                } else {
                    vehicleSelect.innerHTML = '<option value="" disabled>No active vehicles registered</option>';
                }
            })
            .catch(err => {
                vehicleSelect.innerHTML = '<option value="" disabled>Error loading registrations</option>';
            });
    });

    // Add Labour Row
    document.getElementById('add-labour-row').addEventListener('click', function() {
        const row = document.createElement('tr');
        row.className = 'labour-row border-bottom border-secondary border-opacity-30';
        row.innerHTML = `
            <td>
                <select name="labours[\${labourRowIndex}][work_master_id]" class="form-select bg-dark text-white border-secondary shadow-none-focus work-select" required>
                    <option value="" disabled selected>Select Labour</option>
                    @foreach($workMasters as $work)
                        <option value="{{ $work->id }}">{{ $work->work_name }} ({{ $work->work_code }})</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" name="labours[\${labourRowIndex}][labour_charge]" class="form-control bg-dark text-white border-secondary shadow-none-focus charge-input text-end" value="0.00" min="0.00" step="0.01" required>
            </td>
            <td>
                <input type="number" name="labours[\${labourRowIndex}][discount]" class="form-control bg-dark text-white border-secondary shadow-none-focus discount-input text-end" value="0.00" min="0" step="0.01">
            </td>
            <td>
                <input type="number" name="labours[\${labourRowIndex}][gst_percentage]" class="form-control bg-dark text-white border-secondary shadow-none-focus gst-input text-end" value="18.00" min="0" max="100" step="0.01">
            </td>
            <td class="text-end fw-bold text-white row-total-labour fw-mono py-3">0.00</td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger border-0 p-1.5 remove-row" title="Remove row"><i class="bi bi-trash-fill"></i></button>
            </td>
        `;
        labourTableBody.appendChild(row);
        labourRowIndex++;

        attachLabourRowListeners(row);
        calculateEstimates();
    });

    // Add Material Row (Stock)
    document.getElementById('add-material-row').addEventListener('click', function() {
        const row = document.createElement('tr');
        row.className = 'material-row border-bottom border-secondary border-opacity-30';
        row.innerHTML = `
            <td>
                <input type="hidden" name="items[\${itemRowIndex}][is_external]" value="0">
                <select name="items[\${itemRowIndex}][item_id]" class="form-select bg-dark text-white border-secondary shadow-none-focus item-select" required>
                    <option value="" disabled selected>Select Part</option>
                    @foreach($items as $itm)
                        <option value="{{ $itm->id }}">{{ $itm->item_name }} ({{ $itm->item_code }})</option>
                    @endforeach
                </select>
            </td>
            <td class="text-end text-white-50 stock-display fw-mono">0.00</td>
            <td>
                <input type="number" name="items[\${itemRowIndex}][quantity]" class="form-control bg-dark text-white border-secondary shadow-none-focus qty-input text-end" value="1.00" min="0.01" step="0.01" required>
            </td>
            <td>
                <input type="number" name="items[\${itemRowIndex}][rate]" class="form-control bg-dark text-white border-secondary shadow-none-focus item-rate-input text-end" value="0.00" min="0.01" step="0.01" required>
            </td>
            <td class="text-end fw-bold text-white row-total-material fw-mono py-3">0.00</td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger border-0 p-1.5 remove-row" title="Remove row"><i class="bi bi-trash-fill"></i></button>
            </td>
        `;
        materialTableBody.appendChild(row);
        itemRowIndex++;

        attachMaterialRowListeners(row);
        calculateEstimates();
    });

    // Add External Material Row (Non-Stock)
    document.getElementById('add-external-material-row').addEventListener('click', function() {
        const row = document.createElement('tr');
        row.className = 'material-row external-part-row border-bottom border-secondary border-opacity-30';
        row.innerHTML = `
            <td>
                <input type="hidden" name="items[\${itemRowIndex}][is_external]" value="1">
                <input type="text" name="items[\${itemRowIndex}][part_name]" class="form-control bg-dark text-white border-secondary part-name-input" placeholder="Part Name (e.g. Brake Pads)" required>
                <div class="row g-2 mt-1">
                    <div class="col-md-3">
                        <input type="text" name="items[\${itemRowIndex}][brand]" placeholder="Brand" class="form-control bg-dark text-white border-secondary form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="items[\${itemRowIndex}][hsn_code]" placeholder="HSN Code" class="form-control bg-dark text-white border-secondary form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="items[\${itemRowIndex}][vendor_name]" placeholder="Vendor Name" class="form-control bg-dark text-white border-secondary form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="items[\${itemRowIndex}][remarks]" placeholder="Remarks" class="form-control bg-dark text-white border-secondary form-control-sm">
                    </div>
                </div>
            </td>
            <td class="text-end text-white-50 stock-display fw-mono">
                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2.5 py-1">External Purchase</span>
            </td>
            <td>
                <input type="number" name="items[\${itemRowIndex}][quantity]" class="form-control bg-dark text-white border-secondary shadow-none-focus qty-input text-end" value="1.00" min="0.01" step="0.01" required>
            </td>
            <td>
                <input type="number" name="items[\${itemRowIndex}][rate]" class="form-control bg-dark text-white border-secondary shadow-none-focus item-rate-input text-end" value="0.00" min="0.00" step="0.01" placeholder="Selling Rate" required>
                <div class="mt-1">
                    <input type="number" name="items[\${itemRowIndex}][purchase_rate]" placeholder="Purchase Rate" class="form-control bg-dark text-white border-secondary form-control-sm text-end" value="0.00" min="0.00" step="0.01" style="font-size: 0.75rem;">
                </div>
                <div class="mt-1">
                    <input type="number" name="items[\${itemRowIndex}][gst_percentage]" placeholder="GST %" class="form-control bg-dark text-white border-secondary form-control-sm text-end" value="18.00" min="0" max="100" step="0.01" style="font-size: 0.75rem;">
                </div>
            </td>
            <td class="text-end fw-bold text-white row-total-material fw-mono py-3">0.00</td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger border-0 p-1.5 remove-row" title="Remove row"><i class="bi bi-trash-fill"></i></button>
            </td>
        `;
        materialTableBody.appendChild(row);
        itemRowIndex++;

        attachMaterialRowListeners(row);
        calculateEstimates();
    });

    // Remove dynamic row
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            e.target.closest('tr').remove();
            calculateEstimates();
        }
    });

    function attachLabourRowListeners(row) {
        const workSelect = row.querySelector('.work-select');
        const chargeInput = row.querySelector('.charge-input');
        const discountInput = row.querySelector('.discount-input');
        const gstInput = row.querySelector('.gst-input');

        if (workSelect) {
            workSelect.addEventListener('change', function() {
                const workMasterId = this.value;
                fetch(`{{ route('admin.job-cards.get-labour-details') }}?work_master_id=${workMasterId}`)
                    .then(res => res.json())
                    .then(data => {
                        chargeInput.value = parseFloat(data.labour_charge).toFixed(2);
                        gstInput.value = parseFloat(data.gst_percentage).toFixed(2);
                        calculateEstimates();
                    });
            });
        }

        [chargeInput, discountInput, gstInput].forEach(inp => {
            if (inp) inp.addEventListener('input', calculateEstimates);
        });
    }

    function attachMaterialRowListeners(row) {
        const itemSelect = row.querySelector('.item-select');
        const stockDisplay = row.querySelector('.stock-display');
        const qtyInput = row.querySelector('.qty-input');
        const rateInput = row.querySelector('.item-rate-input');
        const purchaseRateInput = row.querySelector('[name*="[purchase_rate]"]');
        const gstInput = row.querySelector('[name*="[gst_percentage]"]');

        if (itemSelect) {
            itemSelect.addEventListener('change', function() {
                const itemId = this.value;
                fetch(`{{ route('admin.job-cards.get-item-details') }}?item_id=${itemId}`)
                    .then(res => res.json())
                    .then(data => {
                        stockDisplay.innerText = parseFloat(data.current_stock).toFixed(2) + ' ' + data.unit;
                        rateInput.value = parseFloat(data.rate).toFixed(2);
                        calculateEstimates();
                    });
            });
        }

        const inputsToWatch = [qtyInput, rateInput];
        if (purchaseRateInput) inputsToWatch.push(purchaseRateInput);
        if (gstInput) inputsToWatch.push(gstInput);

        inputsToWatch.forEach(inp => {
            if (inp) inp.addEventListener('input', calculateEstimates);
        });
    }

    // Initialize existing rows
    document.querySelectorAll('.labour-row').forEach(row => {
        attachLabourRowListeners(row);
    });

    document.querySelectorAll('.material-row').forEach(row => {
        attachMaterialRowListeners(row);
        const itemSelect = row.querySelector('.item-select');
        if (itemSelect && itemSelect.value) {
            const stockDisplay = row.querySelector('.stock-display');
            fetch(`{{ route('admin.job-cards.get-item-details') }}?item_id=${itemSelect.value}`)
                .then(res => res.json())
                .then(data => {
                    stockDisplay.innerText = parseFloat(data.current_stock).toFixed(2) + ' ' + data.unit;
                });
        }
    });

    calculateEstimates();
});
</script>
