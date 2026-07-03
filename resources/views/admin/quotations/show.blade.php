@extends('admin.layouts.app')

@section('title', 'Quotation: ' . $quotation->quotation_no)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-7">
        <h4 class="mb-1 text-white fw-bold">Quotation Estimate Profile</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Showing details for registered quotation: <strong class="text-white">{{ $quotation->quotation_no }}</strong></p>
    </div>
    <div class="col-md-5 d-flex justify-content-md-end gap-2 mt-3 mt-md-0">
        <a href="{{ route('admin.quotations.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Directory
        </a>
        <button type="button" class="btn btn-outline-warning border-warning text-warning hover-bg-warning btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#emailModal">
            <i class="bi bi-envelope"></i> Email Quotation
        </button>
        <a href="{{ route('admin.quotations.print', $quotation) }}" target="_blank" class="btn btn-outline-info border-info text-info hover-bg-info btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-printer"></i> Print / PDF
        </a>
        <a href="{{ route('admin.quotations.edit', $quotation) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-pencil-square"></i> Edit Quotation
        </a>
    </div>
</div>

<!-- Flash messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show bg-success bg-opacity-10 border-success border-opacity-25 text-success rounded-3 mb-4 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Email Mailable Destination Selection Modal -->
<div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary border-opacity-50">
                <h6 class="modal-title text-white fw-bold" id="emailModalLabel"><i class="bi bi-envelope me-2 text-warning"></i> Dispatch Quotation via Email</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.quotations.send-email', $quotation) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="recipient_email" class="form-label text-white-50 small">Destination Email Address</label>
                        <input type="email" class="form-control bg-dark text-white border-secondary shadow-none-focus" id="recipient_email" name="email" value="{{ $quotation->customer->email ?? '' }}" placeholder="recipient@example.com" required>
                        <small class="text-white-50 mt-1 d-block" style="font-size: 0.75rem;">This will dispatch a professional invoice mailable to the client.</small>
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-50">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm rounded-pill px-4 fw-semibold text-dark"><i class="bi bi-send-fill me-1"></i> Send Quotation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Header Details Card -->
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50 pb-3 mb-4">
                <div>
                    <h5 class="text-white mb-1 fw-bold">{{ $quotation->quotation_no }}</h5>
                    @if($quotation->job_card_id)
                        <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">Linked Job Card: <a href="{{ route('admin.job-cards.show', $quotation->job_card_id) }}" class="text-info fw-mono text-decoration-none">{{ $quotation->jobCard->job_card_no }}</a></span>
                    @else
                        <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">Direct Quotation</span>
                    @endif
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <span class="d-block text-white-50 fs-7">Quotation Status</span>
                        @php
                            $badgeClasses = [
                                'Draft' => 'bg-secondary text-white-50 border-secondary',
                                'Pending Approval' => 'bg-warning text-warning border-warning',
                                'Approved' => 'bg-success text-success border-success',
                                'Rejected' => 'bg-danger text-danger border-danger',
                                'Converted to Invoice' => 'bg-info text-info border-info'
                            ];
                        @endphp
                        <span class="badge {{ $badgeClasses[$quotation->status] ?? 'bg-secondary' }} bg-opacity-10 border border-opacity-25 rounded-pill px-3 py-1.5 fs-7 fw-semibold">
                            {{ $quotation->status }}
                        </span>
                    </div>

                    <!-- Workflow Approval Buttons -->
                    @if($quotation->status === 'Draft')
                        <form action="{{ route('admin.quotations.submit-approval', $quotation) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark"><i class="bi bi-send-fill me-1"></i> Submit for Approval</button>
                        </form>
                    @endif

                    @if($quotation->status === 'Pending Approval' && Gate::allows('approve-quotation'))
                        <div class="d-flex gap-1.5">
                            <form action="{{ route('admin.quotations.approve', $quotation) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-bold text-dark"><i class="bi bi-check-circle-fill me-1"></i> Approve</button>
                            </form>
                            <form action="{{ route('admin.quotations.reject', $quotation) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold text-white"><i class="bi bi-x-circle-fill me-1"></i> Reject</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Parameters Grid -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Quotation Date</small>
                    <span class="text-white fw-semibold"><i class="bi bi-calendar-event text-primary me-2"></i> {{ \Carbon\Carbon::parse($quotation->quotation_date)->format('M d, Y') }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Validity Date</small>
                    <span class="text-white fw-semibold"><i class="bi bi-clock-history text-primary me-2"></i> {{ \Carbon\Carbon::parse($quotation->valid_until)->format('M d, Y') }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Customer Name</small>
                    <span class="text-white fw-semibold"><i class="bi bi-person text-primary me-2"></i> {{ $quotation->customer->customer_name }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Vehicle Registration</small>
                    <span class="text-white fw-semibold"><i class="bi bi-car-front text-primary me-2"></i> {{ $quotation->vehicle->registration_no }}</span>
                </div>
            </div>

            <!-- Complaints -->
            <div class="mb-4">
                <h6 class="text-primary fw-semibold mb-2"><i class="bi bi-chat-left-text me-2"></i> Scope of Work Summary</h6>
                <div class="bg-secondary bg-opacity-10 p-3 rounded-3 border border-secondary border-opacity-20">
                    <p class="text-white-50 mb-0 small">{{ $quotation->complaints }}</p>
                </div>
            </div>

            <!-- Creation Log Metadata -->
            <div class="border-top border-secondary border-opacity-30 pt-3">
                <small class="text-white-50">Generated By: <strong class="text-white">{{ $quotation->creator->name ?? 'System' }}</strong> at {{ $quotation->created_at->format('M d, Y h:i A') }}</small>
            </div>
        </div>
    </div>

    <!-- Labour List -->
    <div class="col-12">
        <div class="glass-card p-4">
            <h6 class="text-warning fw-bold mb-3"><i class="bi bi-person-fill-gear me-2"></i> Labour Estimates</h6>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="font-size: 0.875rem;">
                    <thead>
                        <tr class="border-secondary text-white-50">
                            <th class="py-2.5">Labour Code</th>
                            <th>Labour Name</th>
                            <th colspan="2">Labour Charge (Fixed)</th>
                            <th>Discount</th>
                            <th>GST %</th>
                            <th>GST Amount</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="border-secondary text-white-50">
                        @forelse($quotation->labours as $lab)
                            <tr class="border-bottom border-secondary border-opacity-30">
                                <td class="py-2.5 fw-bold text-white fw-mono">{{ $lab->workMaster->work_code ?? 'N/A' }}</td>
                                <td>{{ $lab->workMaster->work_name ?? 'N/A' }}</td>
                                <td class="fw-mono" colspan="2">{{ number_format($lab->labour_charge, 2) }}</td>
                                <td class="fw-mono text-danger">- {{ number_format($lab->discount, 2) }}</td>
                                <td class="fw-mono">{{ number_format($lab->gst_percentage, 2) }}%</td>
                                <td class="fw-mono text-success">+ {{ number_format($lab->gst_amount, 2) }}</td>
                                <td class="text-end fw-bold text-white fw-mono">{{ number_format($lab->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-white-50">No labour operations estimated for this quotation.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Materials List -->
    <div class="col-12">
        <div class="glass-card p-4">
            <h6 class="text-info fw-bold mb-3"><i class="bi bi-box-seam me-2"></i> Parts & Materials Estimates</h6>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="font-size: 0.875rem;">
                    <thead>
                        <tr class="border-secondary text-white-50">
                            <th class="py-2.5">Item Code</th>
                            <th>Item Name</th>
                            <th>Brand</th>
                            <th>Quantity</th>
                            <th>Unit Rate</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="border-secondary text-white-50">
                        @forelse($quotation->items as $itm)
                            <tr class="border-bottom border-secondary border-opacity-30">
                                @if($itm->is_external)
                                    <td class="py-2.5 fw-bold text-warning fw-mono">{{ $itm->hsn_code ?? 'EXT-PART' }}</td>
                                    <td>
                                        <span class="text-white fw-semibold">{{ $itm->part_name }}</span>
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2 py-0.5 small ms-1" style="font-size: 0.7rem;">External Purchase</span>
                                    </td>
                                    <td>{{ $itm->brand ?? 'N/A' }}</td>
                                @else
                                    <td class="py-2.5 fw-bold text-white fw-mono">{{ $itm->item->item_code ?? 'N/A' }}</td>
                                    <td>{{ $itm->item->item_name ?? 'N/A' }}</td>
                                    <td>{{ $itm->item->brand ?? 'N/A' }}</td>
                                @endif
                                <td class="fw-mono fw-bold text-white">{{ number_format($itm->quantity, 2) }}</td>
                                <td class="fw-mono">{{ number_format($itm->rate, 2) }}</td>
                                <td class="text-end fw-bold text-white fw-mono">{{ number_format($itm->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-white-50">No spare parts estimated for this quotation.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Final Estimates Summary -->
    <div class="col-12">
        <div class="row justify-content-end">
            <div class="col-md-5 col-lg-4">
                <div class="glass-card p-4">
                    <h6 class="text-white fw-bold mb-3 border-bottom border-secondary border-opacity-30 pb-2"><i class="bi bi-calculator me-2"></i> Summary Estimates</h6>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50">Labour Total:</span>
                        <span class="fw-semibold text-white fw-mono">{{ number_format($quotation->labour_total, 2) }}</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50">Parts Total:</span>
                        <span class="fw-semibold text-white fw-mono">{{ number_format($quotation->parts_total, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-danger">
                        <span>Labour Discount (-):</span>
                        <span class="fw-semibold fw-mono">- {{ number_format($quotation->discount, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>GST Total:</span>
                        <span class="fw-semibold fw-mono">+ {{ number_format($quotation->gst, 2) }}</span>
                    </div>

                    <hr class="border-secondary border-opacity-30">

                    <div class="d-flex justify-content-between align-items-center bg-warning bg-opacity-10 p-3 rounded-3 border border-warning border-opacity-10">
                        <span class="fw-bold text-warning">Grand Total (INR):</span>
                        <span class="fw-bold text-warning fs-5 fw-mono">{{ number_format($quotation->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
