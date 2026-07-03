@extends('admin.layouts.app')

@section('title', 'Generate GST Invoice')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Generate GST Tax Invoice</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Create a GST compliant invoice for completed Job Card <strong class="text-white">{{ $jobCard->job_card_no }}</strong>.</p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.job-cards.show', $jobCard->id) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Cancel & Back
        </a>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show bg-danger bg-opacity-10 border-danger border-opacity-25 text-danger rounded-3 mb-4 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="glass-card p-4">
            <form action="{{ route('admin.invoices.store') }}" method="POST">
                @csrf
                <input type="hidden" name="job_card_id" value="{{ $jobCard->id }}">

                <!-- Header Info Section -->
                <div class="row g-3 mb-4">
                    <!-- Customer Details (Read Only) -->
                    <div class="col-md-3">
                        <label class="form-label text-white-50 fw-semibold">Customer</label>
                        <input type="text" class="form-control bg-dark text-white-50 border-secondary fw-semibold" value="{{ $jobCard->customer->customer_name }}" readonly>
                    </div>

                    <!-- Vehicle Details (Read Only) -->
                    <div class="col-md-3">
                        <label class="form-label text-white-50 fw-semibold">Vehicle Registration</label>
                        <input type="text" class="form-control bg-dark text-white-50 border-secondary fw-mono" value="{{ $jobCard->vehicle->registration_no }}" readonly>
                    </div>

                    <!-- Invoice Date -->
                    <div class="col-md-3">
                        <label for="invoice_date" class="form-label text-white-50 fw-semibold">Invoice Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('invoice_date') is-invalid @enderror" id="invoice_date" name="invoice_date" value="{{ old('invoice_date', date('Y-m-d')) }}" required>
                        @error('invoice_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tax Type Selector (Intrastate vs Interstate) -->
                    <div class="col-md-3">
                        <label for="tax_type" class="form-label text-white-50 fw-semibold">GST Tax Type <span class="text-danger">*</span></label>
                        <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="tax_type" name="tax_type" required>
                            <option value="Intrastate" {{ old('tax_type', $taxType) === 'Intrastate' ? 'selected' : '' }}>Intrastate (CGST + SGST)</option>
                            <option value="Interstate" {{ old('tax_type', $taxType) === 'Interstate' ? 'selected' : '' }}>Interstate (IGST)</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <!-- Payment Mode -->
                    <div class="col-md-3">
                        <label for="payment_mode" class="form-label text-white-50 fw-semibold">Payment Mode <span class="text-danger">*</span></label>
                        <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="payment_mode" name="payment_mode" required>
                            <option value="Cash">Cash</option>
                            <option value="Card">Card</option>
                            <option value="UPI">UPI</option>
                            <option value="Net Banking">Net Banking</option>
                            <option value="Cheque">Cheque</option>
                        </select>
                    </div>

                    <!-- Payment Status -->
                    <div class="col-md-3">
                        <label for="payment_status" class="form-label text-white-50 fw-semibold">Payment Status <span class="text-danger">*</span></label>
                        <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="payment_status" name="payment_status" required>
                            <option value="Paid">Paid (Deliver Vehicle)</option>
                            <option value="Unpaid">Unpaid</option>
                            <option value="Partially Paid">Partially Paid</option>
                        </select>
                    </div>
                </div>

                <!-- ================= BILLING ITEMS SECTION ================= -->
                <div class="border-top border-secondary border-opacity-30 pt-4 mb-4">
                    <h5 class="text-warning fw-bold mb-3"><i class="bi bi-receipt me-2"></i> Labour Services Operations</h5>
                    <div class="table-responsive mb-4">
                        <table class="table table-dark table-hover align-middle mb-0" id="labour-table">
                            <thead>
                                <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                                    <th style="width: 30%;">Labour Service / Task</th>
                                    <th style="width: 12%;">SAC Code</th>
                                    <th style="width: 10%;" class="text-end">Hours</th>
                                    <th style="width: 12%;" class="text-end">Rate</th>
                                    <th style="width: 10%;" class="text-end">Discount</th>
                                    <th style="width: 8%;" class="text-end">GST %</th>
                                    <th style="width: 15%;" class="text-end">GST (CGST/SGST/IGST)</th>
                                    <th style="width: 15%;" class="text-end">Total Amount</th>
                                </tr>
                            </thead>
                            <tbody class="border-secondary">
                                @php $itemIndex = 0; @endphp
                                @foreach($jobCard->labours as $lab)
                                    <tr class="item-row labour-row border-bottom border-secondary border-opacity-30">
                                        <td>
                                            <input type="hidden" name="items[{{ $itemIndex }}][type]" value="Labour">
                                            <input type="hidden" name="items[{{ $itemIndex }}][reference_id]" value="{{ $lab->work_master_id }}">
                                            <input type="hidden" name="items[{{ $itemIndex }}][description]" value="{{ $lab->workMaster->work_name }}">
                                            <span class="text-white fw-semibold">{{ $lab->workMaster->work_name }}</span>
                                        </td>
                                        <td>
                                            <input type="text" name="items[{{ $itemIndex }}][hsn_sac]" class="form-control form-control-sm bg-dark text-white border-secondary fw-mono" value="998729" required>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $itemIndex }}][quantity]" class="form-control form-control-sm bg-dark text-white border-secondary text-end qty-input" value="{{ $lab->labour_hours }}" step="0.01" readonly>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $itemIndex }}][rate]" class="form-control form-control-sm bg-dark text-white border-secondary text-end rate-input" value="{{ $lab->labour_rate }}" step="0.01" readonly>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $itemIndex }}][discount]" class="form-control form-control-sm bg-dark text-white border-secondary text-end discount-input" value="{{ $lab->discount }}" step="0.01" readonly>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $itemIndex }}][gst_percentage]" class="form-control form-control-sm bg-dark text-white border-secondary text-end gst-input" value="{{ $lab->gst_percentage }}" step="0.01" readonly>
                                        </td>
                                        <td class="text-end text-white-50 small gst-breakdown fw-mono">0.00</td>
                                        <td class="text-end fw-bold text-white row-total fw-mono py-3">0.00</td>
                                    </tr>
                                    @php $itemIndex++; @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <h5 class="text-info fw-bold mb-3"><i class="bi bi-box-seam me-2"></i> Consumed Spare Parts / Materials</h5>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0" id="parts-table">
                            <thead>
                                <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                                    <th style="width: 30%;">Spare Part / Material Description</th>
                                    <th style="width: 12%;">HSN Code</th>
                                    <th style="width: 10%;" class="text-end">Qty Issued</th>
                                    <th style="width: 12%;" class="text-end">Retail Rate</th>
                                    <th style="width: 10%;" class="text-end">Discount</th>
                                    <th style="width: 8%;" class="text-end">GST %</th>
                                    <th style="width: 15%;" class="text-end">GST (CGST/SGST/IGST)</th>
                                    <th style="width: 15%;" class="text-end">Total Amount</th>
                                </tr>
                            </thead>
                            <tbody class="border-secondary">
                                @forelse($groupedParts as $part)
                                    <tr class="item-row part-row border-bottom border-secondary border-opacity-30">
                                        <td>
                                            <input type="hidden" name="items[{{ $itemIndex }}][type]" value="Part">
                                            <input type="hidden" name="items[{{ $itemIndex }}][reference_id]" value="{{ $part->item_id }}">
                                            <input type="hidden" name="items[{{ $itemIndex }}][description]" value="{{ $part->item_name }}">
                                            <span class="text-white fw-semibold">{{ $part->item_name }}</span>
                                        </td>
                                        <td>
                                            <input type="text" name="items[{{ $itemIndex }}][hsn_sac]" class="form-control form-control-sm bg-dark text-white border-secondary fw-mono" value="8708" required>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $itemIndex }}][quantity]" class="form-control form-control-sm bg-dark text-white border-secondary text-end qty-input" value="{{ $part->quantity }}" step="0.01" readonly>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $itemIndex }}][rate]" class="form-control form-control-sm bg-dark text-white border-secondary text-end rate-input" value="{{ $part->rate }}" step="0.01" readonly>
                                        </td>
                                        <td>
                                            <input type="number" name="items[{{ $itemIndex }}][discount]" class="form-control form-control-sm bg-dark text-white border-secondary text-end discount-input" value="0.00" step="0.01" readonly>
                                        </td>
                                        <td>
                                            <!-- Standard automotive spare parts GST is generally 18% or 28%; let's default to 18.00% -->
                                            <input type="number" name="items[{{ $itemIndex }}][gst_percentage]" class="form-control form-control-sm bg-dark text-white border-secondary text-end gst-input" value="18.00" step="0.01" readonly>
                                        </td>
                                        <td class="text-end text-white-50 small gst-breakdown fw-mono">0.00</td>
                                        <td class="text-end fw-bold text-white row-total fw-mono py-3">0.00</td>
                                    </tr>
                                    @php $itemIndex++; @endphp
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-white-50">No consumed spare parts found. Check if materials have been issued.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ================= SUMMARY ESTIMATES PANEL ================= -->
                <div class="row mb-4 justify-content-end">
                    <div class="col-md-5 col-lg-4">
                        <div class="bg-secondary bg-opacity-10 border border-secondary border-opacity-35 p-4 rounded-3 shadow-sm">
                            <h6 class="text-white fw-bold mb-3 border-bottom border-secondary border-opacity-30 pb-2"><i class="bi bi-calculator me-2"></i> Summary GST Calculation</h6>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-white-50">Labour Total:</span>
                                <span id="summary-labour-total" class="fw-semibold text-white fw-mono">0.00</span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-white-50">Parts Total:</span>
                                <span id="summary-parts-total" class="fw-semibold text-white fw-mono">0.00</span>
                            </div>

                            <div class="d-flex justify-content-between mb-2 text-danger">
                                <span>Discount (-):</span>
                                <span id="summary-discount" class="fw-semibold fw-mono">0.00</span>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-white-50">Taxable Value:</span>
                                <span id="summary-taxable" class="fw-semibold text-white fw-mono">0.00</span>
                            </div>

                            <!-- CGST/SGST block -->
                            <div id="cgst-sgst-summary-block">
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>CGST Total (+):</span>
                                    <span id="summary-cgst" class="fw-semibold fw-mono">0.00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>SGST Total (+):</span>
                                    <span id="summary-sgst" class="fw-semibold fw-mono">0.00</span>
                                </div>
                            </div>

                            <!-- IGST block -->
                            <div id="igst-summary-block" class="d-none">
                                <div class="d-flex justify-content-between mb-2 text-success">
                                    <span>IGST Total (+):</span>
                                    <span id="summary-igst" class="fw-semibold fw-mono">0.00</span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between mb-2 text-white-50">
                                <span>Round Off:</span>
                                <span id="summary-round-off" class="fw-mono">0.00</span>
                            </div>

                            <hr class="border-secondary border-opacity-30">

                            <div class="d-flex justify-content-between align-items-center bg-success bg-opacity-10 p-3 rounded-3 border border-success border-opacity-10">
                                <span class="fw-bold text-success">Grand Total (INR):</span>
                                <span id="summary-grand-total" class="fw-bold text-success fs-5 fw-mono">0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Action -->
                <div class="d-flex justify-content-end gap-2 border-top border-secondary border-opacity-50 pt-3 mt-4">
                    <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill"></i> Save & Post Invoice
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const taxTypeSelect = document.getElementById('tax_type');
    const cgstSgstBlock = document.getElementById('cgst-sgst-summary-block');
    const igstBlock = document.getElementById('igst-summary-block');

    function calculateTaxes() {
        const taxType = taxTypeSelect.value;
        let labourTotal = 0.00;
        let partsTotal = 0.00;
        let discountTotal = 0.00;

        let cgstTotal = 0.00;
        let sgstTotal = 0.00;
        let igstTotal = 0.00;

        // Toggle summary blocks display
        if (taxType === 'Intrastate') {
            cgstSgstBlock.classList.remove('d-none');
            igstBlock.classList.add('d-none');
        } else {
            cgstSgstBlock.classList.add('d-none');
            igstBlock.classList.remove('d-none');
        }

        // Loop rows
        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const rate = parseFloat(row.querySelector('.rate-input').value) || 0;
            const discount = parseFloat(row.querySelector('.discount-input').value) || 0;
            const gstPercentage = parseFloat(row.querySelector('.gst-input').value) || 0;

            const baseAmount = (qty * rate) - discount;

            if (row.classList.contains('labour-row')) {
                labourTotal += (qty * rate);
            } else {
                partsTotal += (qty * rate);
            }
            discountTotal += discount;

            let rowCgst = 0;
            let rowSgst = 0;
            let rowIgst = 0;

            if (taxType === 'Intrastate') {
                rowCgst = (baseAmount * (gstPercentage / 2)) / 100;
                rowSgst = (baseAmount * (gstPercentage / 2)) / 100;
                cgstTotal += rowCgst;
                sgstTotal += rowSgst;
                
                row.querySelector('.gst-breakdown').innerHTML = `
                    CGST: ${rowCgst.toFixed(2)} (${(gstPercentage/2)}%)<br>
                    SGST: ${rowSgst.toFixed(2)} (${(gstPercentage/2)}%)
                `;
            } else {
                rowIgst = (baseAmount * gstPercentage) / 100;
                igstTotal += rowIgst;

                row.querySelector('.gst-breakdown').innerHTML = `
                    IGST: ${rowIgst.toFixed(2)} (${gstPercentage}%)
                `;
            }

            const rowTotal = baseAmount + rowCgst + rowSgst + rowIgst;
            row.querySelector('.row-total').innerText = rowTotal.toFixed(2);
        });

        const taxableAmount = (labourTotal + partsTotal) - discountTotal;
        const subTotal = taxableAmount + cgstTotal + sgstTotal + igstTotal;
        const grandTotal = Math.round(subTotal);
        const roundOff = grandTotal - subTotal;

        document.getElementById('summary-labour-total').innerText = labourTotal.toFixed(2);
        document.getElementById('summary-parts-total').innerText = partsTotal.toFixed(2);
        document.getElementById('summary-discount').innerText = discountTotal.toFixed(2);
        document.getElementById('summary-taxable').innerText = taxableAmount.toFixed(2);
        document.getElementById('summary-cgst').innerText = cgstTotal.toFixed(2);
        document.getElementById('summary-sgst').innerText = sgstTotal.toFixed(2);
        document.getElementById('summary-igst').innerText = igstTotal.toFixed(2);
        document.getElementById('summary-round-off').innerText = roundOff.toFixed(2);
        document.getElementById('summary-grand-total').innerText = grandTotal.toFixed(2);
    }

    taxTypeSelect.addEventListener('change', calculateTaxes);

    // Initial tax calculation
    calculateTaxes();
});
</script>
@endsection
