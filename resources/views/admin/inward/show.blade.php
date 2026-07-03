@extends('admin.layouts.app')

@section('title', 'Inward Details: ' . $inward->inward_no)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Inward Invoice Receipt</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Showing details for inward receipt number: <strong class="text-white">{{ $inward->inward_no }}</strong></p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.inwards.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Receipts
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Header Summary Card -->
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50 pb-3 mb-4">
                <div>
                    <h5 class="text-white mb-1 fw-bold">{{ $inward->inward_no }}</h5>
                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">Purpose: {{ $inward->inward_purpose }}</span>
                </div>
                <div class="text-end">
                    <span class="d-block text-white-50 fs-7">Invoice Status</span>
                    <span class="badge {{ $inward->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $inward->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-3 py-1.5 fs-7 fw-semibold">
                        {{ $inward->status }}
                    </span>
                </div>
            </div>

            <!-- Parameters Grid -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Vendor / supplier</small>
                        <span class="fw-bold text-white fs-6"><i class="bi bi-building text-primary me-2"></i> {{ $inward->vendor->company_name }}</span>
                    </div>
                </div>

                @if ($inward->inward_purpose === 'Specific' && $inward->vehicle)
                    <div class="col-md-4">
                        <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                            <small class="text-white-50 d-block fs-7 mb-1">Vehicle Registration</small>
                            <span class="fw-semibold text-white"><i class="bi bi-truck text-primary me-2"></i> {{ $inward->vehicle->registration_no }}</span>
                        </div>
                    </div>
                @endif

                <div class="col-md-2">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Bill Reference No</small>
                        <span class="fw-semibold text-white fw-mono"><i class="bi bi-receipt text-primary me-2"></i> {{ $inward->bill_no }}</span>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Bill Date</small>
                        <span class="fw-semibold text-white"><i class="bi bi-calendar3 text-primary me-2"></i> {{ \Carbon\Carbon::parse($inward->bill_date)->format('M d, Y') }}</span>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Inward Date</small>
                        <span class="fw-semibold text-white"><i class="bi bi-calendar-check text-primary me-2"></i> {{ \Carbon\Carbon::parse($inward->inward_date)->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            @if ($inward->remarks)
                <div class="mb-4 bg-secondary bg-opacity-15 p-3 rounded-3 border border-secondary border-opacity-20">
                    <small class="text-white-50 d-block fs-7 mb-1">Remarks</small>
                    <span class="text-white-50">{{ $inward->remarks }}</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Items Grid Table -->
    <div class="col-12">
        <div class="glass-card p-4">
            <h6 class="text-warning fw-bold mb-3 border-bottom border-secondary border-opacity-30 pb-2"><i class="bi bi-box-seam me-2"></i> Receipt Items Directory</h6>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                            <th class="py-3 ps-2">Item Name</th>
                            <th class="py-3">Item Code</th>
                            <th class="py-3">Type</th>
                            <th class="py-3">Quantity</th>
                            <th class="py-3">MRP</th>
                            <th class="py-3">Purchase Rate</th>
                            <th class="py-3 text-end pe-2">Purchase Value</th>
                        </tr>
                    </thead>
                    <tbody class="border-secondary" style="font-size: 0.875rem;">
                        @foreach($inward->items as $row)
                            <tr class="border-bottom border-secondary border-opacity-50">
                                <td class="py-3 ps-2 fw-semibold text-white">{{ $row->item->item_name }}</td>
                                <td class="py-3 text-white-50 fw-mono">{{ $row->item->item_code }}</td>
                                <td class="py-3 text-white-50">{{ $row->item->type }}</td>
                                <td class="py-3 text-white-50">{{ $row->quantity }}</td>
                                <td class="py-3 text-white-50 fw-mono">{{ number_format($row->mrp, 2) }}</td>
                                <td class="py-3 text-white-50 fw-mono">{{ number_format($row->purchase_rate, 2) }}</td>
                                <td class="py-3 text-end pe-2 fw-bold text-warning fw-mono">{{ number_format($row->purchase_value, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-top border-secondary fw-bold text-white fs-5">
                            <td colspan="6" class="text-end py-3 pe-4">Invoice Grand Total (INR):</td>
                            <td class="text-end pe-2 py-3 text-warning fw-mono">{{ number_format($inward->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-between align-items-center">
                <small class="text-white-50">Logged By: <strong class="text-white">{{ $inward->creator->name ?? 'System' }}</strong> at {{ $inward->created_at->format('M d, Y h:i A') }}</small>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.inwards.edit', $inward) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
                        <i class="bi bi-pencil-square"></i> Edit Receipt
                    </a>
                    <form action="{{ route('admin.inwards.destroy', $inward) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this inward receipt?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                            <i class="bi bi-trash3-fill"></i> Delete Receipt
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
