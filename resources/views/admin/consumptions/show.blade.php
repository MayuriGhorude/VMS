@extends('admin.layouts.app')

@section('title', 'Consumption Details: ' . $consumption->consumption_no)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-7">
        <h4 class="mb-1 text-white fw-bold">Consumption Order Details</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Showing details and FIFO stock batch allocations for: <strong class="text-white">{{ $consumption->consumption_no }}</strong></p>
    </div>
    <div class="col-md-5 d-flex justify-content-md-end gap-2 mt-3 mt-md-0">
        <a href="{{ route('admin.consumptions.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Directory
        </a>
        <form action="{{ route('admin.consumptions.destroy', $consumption) }}" method="POST" onsubmit="return confirm('WARNING: Deleting this consumption will restore the quantities to their respective FIFO batches and revert current stock counts. Do you want to proceed?');" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                <i class="bi bi-arrow-counterclockwise"></i> Reverse & Delete
            </button>
        </form>
    </div>
</div>

<div class="row g-4">
    <!-- Header Details Card -->
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50 pb-3 mb-4 flex-wrap gap-3">
                <div>
                    <h5 class="text-white mb-1 fw-bold">{{ $consumption->consumption_no }}</h5>
                    @php
                        $badgeClasses = [
                            'Draft' => 'bg-secondary text-white-50 border-secondary',
                            'Pending Approval' => 'bg-warning text-warning border-warning',
                            'Approved' => 'bg-success text-success border-success',
                            'Rejected' => 'bg-danger text-danger border-danger'
                        ];
                    @endphp
                    <span class="badge {{ $badgeClasses[$consumption->status] ?? 'bg-secondary' }} bg-opacity-10 border border-opacity-25 rounded-pill px-3 py-1">
                        {{ $consumption->status ?? 'Pending Approval' }}
                    </span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    @if(($consumption->status ?? 'Pending Approval') === 'Pending Approval' && Gate::allows('approve-consumption'))
                        <div class="d-flex gap-1.5 me-3">
                            <form action="{{ route('admin.consumptions.approve', $consumption) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-bold text-dark"><i class="bi bi-check-circle-fill me-1"></i> Approve & Deduct Stock</button>
                            </form>
                            <form action="{{ route('admin.consumptions.reject', $consumption) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold text-white"><i class="bi bi-x-circle-fill me-1"></i> Reject</button>
                            </form>
                        </div>
                    @endif
                    <div class="text-end">
                        <span class="d-block text-white-50 fs-7">Job Card Reference</span>
                        <a href="{{ route('admin.job-cards.show', $consumption->job_card_id) }}" class="text-info fw-semibold fw-mono text-decoration-none fs-7">
                            {{ $consumption->jobCard->job_card_no }} <i class="bi bi-box-arrow-up-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Parameters Grid -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Issue Date</small>
                    <span class="text-white fw-semibold"><i class="bi bi-calendar-event text-primary me-2"></i> {{ \Carbon\Carbon::parse($consumption->consumption_date)->format('M d, Y') }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Customer Name</small>
                    <span class="text-white fw-semibold"><i class="bi bi-person text-primary me-2"></i> {{ $consumption->jobCard->customer->customer_name }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Vehicle Registration</small>
                    <span class="text-white fw-semibold"><i class="bi bi-car-front text-primary me-2"></i> {{ $consumption->jobCard->vehicle->registration_no }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Posted By</small>
                    <span class="text-white fw-semibold"><i class="bi bi-person-workspace text-primary me-2"></i> {{ $consumption->creator->name ?? 'System' }}</span>
                </div>
            </div>

            <!-- Remarks -->
            @if($consumption->remarks)
                <div class="mb-2">
                    <h6 class="text-primary fw-semibold mb-2"><i class="bi bi-chat-left-text me-2"></i> Remarks</h6>
                    <div class="bg-secondary bg-opacity-10 p-3 rounded-3 border border-secondary border-opacity-20">
                        <p class="text-white-50 mb-0 small">{{ $consumption->remarks }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Consumed Items List -->
    <div class="col-md-6">
        <div class="glass-card p-4 h-100">
            <h6 class="text-info fw-bold mb-3"><i class="bi bi-box-seam me-2"></i> Consumed Spare Parts / Materials</h6>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="font-size: 0.875rem;">
                    <thead>
                        <tr class="border-secondary text-white-50">
                            <th class="py-2.5">Item Code</th>
                            <th>Item Name</th>
                            <th class="text-end">Issued Qty</th>
                        </tr>
                    </thead>
                    <tbody class="border-secondary text-white-50">
                        @foreach($consumption->details as $det)
                            <tr class="border-bottom border-secondary border-opacity-30">
                                @if($det->is_external)
                                    <td class="py-2.5 fw-bold text-warning fw-mono">{{ $det->hsn_code ?? 'EXT-PART' }}</td>
                                    <td>
                                        <span class="text-white fw-semibold">{{ $det->part_name }}</span>
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2 py-0.5 small ms-1" style="font-size: 0.7rem;">External Purchase</span>
                                    </td>
                                    <td class="text-end fw-bold text-white fw-mono">{{ number_format($det->quantity, 2) }} Nos</td>
                                @else
                                    <td class="py-2.5 fw-bold text-white fw-mono">{{ $det->item->item_code ?? 'N/A' }}</td>
                                    <td>{{ $det->item->item_name ?? 'N/A' }}</td>
                                    <td class="text-end fw-bold text-white fw-mono">{{ number_format($det->quantity, 2) }} {{ $det->item->unit ?? 'Nos' }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- FIFO Batch Allocations Trace -->
    <div class="col-md-6">
        <div class="glass-card p-4 h-100">
            <h6 class="text-warning fw-bold mb-3"><i class="bi bi-clock-history me-2"></i> FIFO Batch Consumption Logs</h6>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="font-size: 0.875rem;">
                    <thead>
                        <tr class="border-secondary text-white-50">
                            <th class="py-2.5">Item Name</th>
                            <th>Inward Batch Ref.</th>
                            <th>Batch Date</th>
                            <th class="text-end">Qty Drawn</th>
                        </tr>
                    </thead>
                    <tbody class="border-secondary text-white-50">
                        @php $hasLogs = false; @endphp
                        @foreach($consumption->details as $det)
                            @if(!$det->is_external)
                                @foreach($det->batchLogs as $blog)
                                    @php $hasLogs = true; @endphp
                                    <tr class="border-bottom border-secondary border-opacity-30">
                                        <td class="py-2.5">{{ $det->item->item_name }}</td>
                                        <td class="fw-semibold text-info fw-mono">
                                            @if($blog->inwardItem && $blog->inwardItem->inward)
                                                <a href="{{ route('admin.inwards.index', ['inward_no' => $blog->inwardItem->inward->inward_no]) }}" class="text-info text-decoration-none">
                                                    {{ $blog->inwardItem->inward->inward_no }}
                                                </a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>
                                            @if($blog->inwardItem && $blog->inwardItem->inward)
                                                {{ \Carbon\Carbon::parse($blog->inwardItem->inward->inward_date)->format('M d, Y') }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold text-warning fw-mono">{{ number_format($blog->quantity, 2) }} {{ $det->item->unit }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        @endforeach

                        @if(!$hasLogs)
                            <tr>
                                <td colspan="4" class="text-center py-4 text-white-50">No FIFO batch details traced.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
