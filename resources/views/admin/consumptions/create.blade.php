@extends('admin.layouts.app')

@section('title', 'Issue Materials / Consumption')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Issue Materials / Consumption</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Issue spare parts and materials for repair work orders. Uses FIFO Inventory Logic to automatically deduct from the oldest stock batches.</p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.consumptions.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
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
            <form action="{{ route('admin.consumptions.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-4">
                    <!-- Job Card Selection -->
                    <div class="col-md-5">
                        <label for="job_card_id" class="form-label text-white-50 fw-semibold">Link Approved Job Card <span class="text-danger">*</span></label>
                        <select class="form-select bg-dark text-white border-secondary shadow-none-focus @error('job_card_id') is-invalid @enderror" id="job_card_id" name="job_card_id" required>
                            <option value="" disabled {{ !$consumption->job_card_id ? 'selected' : '' }}>Select Job Card</option>
                            @foreach($jobCards as $jc)
                                <option value="{{ $jc->id }}" {{ old('job_card_id', $consumption->job_card_id) == $jc->id ? 'selected' : '' }}>
                                    {{ $jc->job_card_no }} - {{ $jc->customer->customer_name }} ({{ $jc->vehicle->registration_no }}) [Status: {{ $jc->status }}]
                                </option>
                            @endforeach
                        </select>
                        @error('job_card_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Consumption Date -->
                    <div class="col-md-3">
                        <label for="consumption_date" class="form-label text-white-50 fw-semibold">Issue/Consumption Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('consumption_date') is-invalid @enderror" id="consumption_date" name="consumption_date" value="{{ old('consumption_date', $consumption->consumption_date ? \Carbon\Carbon::parse($consumption->consumption_date)->format('Y-m-d') : date('Y-m-d')) }}" required>
                        @error('consumption_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remarks -->
                    <div class="col-md-4">
                        <label for="remarks" class="form-label text-white-50 fw-semibold">Remarks</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus @error('remarks') is-invalid @enderror" id="remarks" name="remarks" value="{{ old('remarks', $consumption->remarks) }}" placeholder="Optional notes...">
                        @error('remarks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Materials Consumption Table -->
                <div class="border-top border-secondary border-opacity-30 pt-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="text-info fw-bold mb-0"><i class="bi bi-box-seam me-2"></i> Materials / Parts Consumption List</h5>
                        <button type="button" id="add-manual-item" class="btn btn-outline-info btn-sm rounded-pill px-3 py-1.5 d-flex align-items-center gap-1">
                            <i class="bi bi-plus-circle"></i> Add Spare Part Manually
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0" id="consumption-table">
                            <thead>
                                <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                                    <th style="width: 45%;">Spare Part / Material <span class="text-danger">*</span></th>
                                    <th style="width: 20%;" class="text-end">Current Stock</th>
                                    <th style="width: 15%;" class="text-end">Job Card Qty</th>
                                    <th style="width: 15%;">Issue Qty <span class="text-danger">*</span></th>
                                    <th style="width: 5%;" class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody class="border-secondary">
                                <!-- Dynamically loaded rows or old values -->
                                @php $itemIndex = 0; @endphp
                                @if(old('items', $itemsToConsume))
                                    @foreach(old('items', $itemsToConsume) as $index => $row)
                                        @php
                                            $rowObj = is_array($row) ? (object)$row : $row;
                                            $isExt = !empty($rowObj->is_external);
                                            $itemModel = !$isExt ? \App\Models\Item::find($rowObj->item_id) : null;
                                        @endphp
                                        @if($isExt)
                                            <tr class="item-row border-bottom border-secondary border-opacity-30">
                                                <td>
                                                    <input type="hidden" name="items[{{ $index }}][is_external]" value="1">
                                                    <input type="hidden" name="items[{{ $index }}][part_name]" value="{{ $rowObj->part_name ?? $rowObj->item_name }}">
                                                    <input type="hidden" name="items[{{ $index }}][brand]" value="{{ $rowObj->brand ?? '' }}">
                                                    <input type="hidden" name="items[{{ $index }}][hsn_code]" value="{{ $rowObj->hsn_code ?? '' }}">
                                                    <input type="hidden" name="items[{{ $index }}][purchase_rate]" value="{{ $rowObj->purchase_rate ?? 0 }}">
                                                    <input type="hidden" name="items[{{ $index }}][rate]" value="{{ $rowObj->rate ?? 0 }}">
                                                    <input type="hidden" name="items[{{ $index }}][gst_percentage]" value="{{ $rowObj->gst_percentage ?? 18 }}">
                                                    <input type="hidden" name="items[{{ $index }}][vendor_name]" value="{{ $rowObj->vendor_name ?? '' }}">
                                                    <input type="hidden" name="items[{{ $index }}][remarks]" value="{{ $rowObj->remarks ?? '' }}">
                                                    <span class="text-white fw-semibold">{{ $rowObj->part_name ?? $rowObj->item_name }} (External Purchase)</span>
                                                </td>
                                                <td class="text-end text-white-50 fw-mono">
                                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2">External</span>
                                                </td>
                                                <td class="text-end text-info fw-mono">{{ number_format($rowObj->quantity ?? 0, 2) }}</td>
                                                <td>
                                                    <input type="number" name="items[{{ $index }}][quantity]" class="form-control bg-dark text-white border-secondary shadow-none-focus qty-input text-end" value="{{ old('items.'.$index.'.quantity', $rowObj->quantity) }}" min="0.01" step="0.01" required>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-outline-danger border-0 p-1.5 remove-row" title="Remove row"><i class="bi bi-trash-fill"></i></button>
                                                </td>
                                            </tr>
                                            @php $itemIndex = $index + 1; @endphp
                                        @elseif($itemModel)
                                            <tr class="item-row border-bottom border-secondary border-opacity-30">
                                                <td>
                                                    <input type="hidden" name="items[{{ $index }}][is_external]" value="0">
                                                    <input type="hidden" name="items[{{ $index }}][item_id]" value="{{ $rowObj->item_id }}">
                                                    <span class="text-white fw-semibold">{{ $itemModel->item_name }} ({{ $itemModel->item_code }})</span>
                                                </td>
                                                <td class="text-end text-white-50 fw-mono">{{ number_format($itemModel->current_stock, 2) }} {{ $itemModel->unit }}</td>
                                                <td class="text-end text-info fw-mono">{{ number_format($rowObj->quantity ?? 0, 2) }}</td>
                                                <td>
                                                    <input type="number" name="items[{{ $index }}][quantity]" class="form-control bg-dark text-white border-secondary shadow-none-focus qty-input text-end" value="{{ old('items.'.$index.'.quantity', $rowObj->quantity) }}" min="0.01" step="0.01" max="{{ $itemModel->current_stock }}" required>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-outline-danger border-0 p-1.5 remove-row" title="Remove row"><i class="bi bi-trash-fill"></i></button>
                                                </td>
                                            </tr>
                                            @php $itemIndex = $index + 1; @endphp
                                        @endif
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="d-flex justify-content-end gap-2 border-top border-secondary border-opacity-50 pt-3 mt-4">
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
                        <i class="bi bi-box-arrow-right"></i> Issue & Post Stock
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let rowIndex = {{ $itemIndex }};
    const tableBody = document.querySelector('#consumption-table tbody');
    const jobCardSelect = document.getElementById('job_card_id');

    // Load Job Card reserved items
    jobCardSelect.addEventListener('change', function() {
        const jcId = this.value;
        tableBody.innerHTML = '<tr><td colspan="5" class="text-center py-3 text-white-50"><i class="bi bi-arrow-repeat animate-spin me-2"></i> Loading reserved parts...</td></tr>';

        fetch(`{{ route('admin.consumptions.get-job-card-items') }}?job_card_id=${jcId}`)
            .then(res => res.json())
            .then(data => {
                tableBody.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(row => {
                        const tr = document.createElement('tr');
                        tr.className = 'item-row border-bottom border-secondary border-opacity-30';
                        if (row.is_external) {
                            tr.innerHTML = `
                                <td>
                                    <input type="hidden" name="items[\${rowIndex}][is_external]" value="1">
                                    <input type="hidden" name="items[\${rowIndex}][part_name]" value="\${row.item_name}">
                                    <input type="hidden" name="items[\${rowIndex}][brand]" value="\${row.brand || ''}">
                                    <input type="hidden" name="items[\${rowIndex}][hsn_code]" value="\${row.hsn_code || ''}">
                                    <input type="hidden" name="items[\${rowIndex}][purchase_rate]" value="\${row.purchase_rate || 0}">
                                    <input type="hidden" name="items[\${rowIndex}][rate]" value="\${row.rate || 0}">
                                    <input type="hidden" name="items[\${rowIndex}][gst_percentage]" value="\${row.gst_percentage || 18}">
                                    <input type="hidden" name="items[\${rowIndex}][vendor_name]" value="\${row.vendor_name || ''}">
                                    <input type="hidden" name="items[\${rowIndex}][remarks]" value="\${row.remarks || ''}">
                                    <span class="text-white fw-semibold">\${row.item_name} (External Purchase)</span>
                                </td>
                                <td class="text-end text-white-50 fw-mono">
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2">External</span>
                                </td>
                                <td class="text-end text-info fw-mono">\${parseFloat(row.quantity).toFixed(2)}</td>
                                <td>
                                    <input type="number" name="items[\${rowIndex}][quantity]" class="form-control bg-dark text-white border-secondary shadow-none-focus qty-input text-end" value="\${parseFloat(row.quantity).toFixed(2)}" min="0.01" step="0.01" required>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger border-0 p-1.5 remove-row" title="Remove row"><i class="bi bi-trash-fill"></i></button>
                                </td>
                            `;
                        } else {
                            tr.innerHTML = `
                                <td>
                                    <input type="hidden" name="items[\${rowIndex}][is_external]" value="0">
                                    <input type="hidden" name="items[\${rowIndex}][item_id]" value="\${row.item_id}">
                                    <span class="text-white fw-semibold">\${row.item_name} (\${row.item_code})</span>
                                </td>
                                <td class="text-end text-white-50 fw-mono">\${parseFloat(row.current_stock).toFixed(2)} \${row.unit}</td>
                                <td class="text-end text-info fw-mono">\${parseFloat(row.quantity).toFixed(2)}</td>
                                <td>
                                    <input type="number" name="items[\${rowIndex}][quantity]" class="form-control bg-dark text-white border-secondary shadow-none-focus qty-input text-end" value="\${parseFloat(row.quantity).toFixed(2)}" min="0.01" step="0.01" max="\${row.current_stock}" required>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger border-0 p-1.5 remove-row" title="Remove row"><i class="bi bi-trash-fill"></i></button>
                                </td>
                            `;
                        }
                        tableBody.appendChild(tr);
                        rowIndex++;
                    });
                } else {
                    tableBody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-white-50">No spare parts reserved on this Job Card. Add parts manually.</td></tr>';
                }
            })
            .catch(err => {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center py-3 text-danger">Error loading job card parts.</td></tr>';
            });
    });

    // Add Manual Item Row
    document.getElementById('add-manual-item').addEventListener('click', function() {
        // Clear empty rows warning
        if (tableBody.querySelectorAll('tr').length === 1 && tableBody.querySelector('td[colspan]')) {
            tableBody.innerHTML = '';
        }

        const tr = document.createElement('tr');
        tr.className = 'item-row border-bottom border-secondary border-opacity-30';
        tr.innerHTML = `
            <td>
                <input type="hidden" name="items[\${rowIndex}][is_external]" value="0">
                <select name="items[\${rowIndex}][item_id]" class="form-select bg-dark text-white border-secondary shadow-none-focus manual-item-select" required>
                    <option value="" disabled selected>Select Part</option>
                    @foreach($allItems as $itm)
                        <option value="{{ $itm->id }}">{{ $itm->item_name }} ({{ $itm->item_code }})</option>
                    @endforeach
                </select>
            </td>
            <td class="text-end text-white-50 stock-display fw-mono">0.00</td>
            <td class="text-end text-muted fw-mono">0.00</td>
            <td>
                <input type="number" name="items[\${rowIndex}][quantity]" class="form-control bg-dark text-white border-secondary shadow-none-focus qty-input text-end" value="1.00" min="0.01" step="0.01" required>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger border-0 p-1.5 remove-row" title="Remove row"><i class="bi bi-trash-fill"></i></button>
            </td>
        `;
        tableBody.appendChild(tr);

        // Fetch stock for manual item on change
        const select = tr.querySelector('.manual-item-select');
        const stockDisplay = tr.querySelector('.stock-display');
        const qtyInput = tr.querySelector('.qty-input');

        select.addEventListener('change', function() {
            fetch(`{{ route('admin.job-cards.get-item-details') }}?item_id=\${this.value}`)
                .then(res => res.json())
                .then(data => {
                    stockDisplay.innerText = parseFloat(data.current_stock).toFixed(2) + ' ' + data.unit;
                    qtyInput.max = data.current_stock;
                });
        });

        rowIndex++;
    });

    // Remove row trigger
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-row')) {
            e.target.closest('tr').remove();
            if (tableBody.querySelectorAll('tr').length === 0) {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-white-50">List is empty. Select a Job Card or add manually.</td></tr>';
            }
        }
    });
});
</script>
@endsection
