@extends('admin.layouts.app')

@section('title', 'Invoice: ' . $invoice->invoice_no)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-7">
        <h4 class="mb-1 text-white fw-bold">Tax Invoice Profile</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Showing details for posted tax invoice: <strong class="text-white">{{ $invoice->invoice_no }}</strong></p>
    </div>
    <div class="col-md-5 d-flex justify-content-md-end gap-2 mt-3 mt-md-0">
        <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Directory
        </a>
        <button type="button" class="btn btn-outline-warning border-warning text-warning hover-bg-warning btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#emailModal">
            <i class="bi bi-envelope"></i> Email Invoice
        </button>
        <a href="{{ route('admin.invoices.print', $invoice) }}" target="_blank" class="btn btn-outline-success border-success text-success hover-bg-success btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-printer"></i> Print A4 (GST Format)
        </a>
        <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this invoice?');" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger border-danger border-opacity-25 text-danger hover-bg-danger btn-sm rounded-circle p-1.5" title="Soft Delete">
                <i class="bi bi-trash3-fill"></i>
            </button>
        </form>
    </div>
</div>

<!-- Flash messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show bg-success bg-opacity-10 border-success border-opacity-25 text-success rounded-3 mb-4 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Email Mailable Destination Modal -->
<div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary border-opacity-50">
                <h6 class="modal-title text-white fw-bold" id="emailModalLabel"><i class="bi bi-envelope me-2 text-warning"></i> Dispatch Invoice via Email</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.invoices.send-email', $invoice) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="recipient_email" class="form-label text-white-50 small">Customer Email Address</label>
                        <input type="email" class="form-control bg-dark text-white border-secondary shadow-none-focus" id="recipient_email" name="email" value="{{ $invoice->customer->email ?? '' }}" placeholder="customer@example.com" required>
                        <small class="text-white-50 mt-1 d-block" style="font-size: 0.75rem;">This will send a professional tax invoice summary to the customer.</small>
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-50">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-sm rounded-pill px-4 fw-semibold text-dark"><i class="bi bi-send-fill me-1"></i> Send Invoice</button>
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
                    <h5 class="text-white mb-1 fw-bold">{{ $invoice->invoice_no }}</h5>
                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">Job Card Link: <a href="{{ route('admin.job-cards.show', $invoice->job_card_id) }}" class="text-info fw-mono text-decoration-none">{{ $invoice->jobCard->job_card_no }}</a></span>
                </div>
                <div class="text-end">
                    <span class="d-block text-white-50 fs-7">Payment Status</span>
                    @php
                        $statusColors = [
                            'Paid' => 'bg-success text-success border-success',
                            'Unpaid' => 'bg-danger text-danger border-danger',
                            'Partially Paid' => 'bg-warning text-warning border-warning'
                        ];
                    @endphp
                    <span class="badge {{ $statusColors[$invoice->payment_status] ?? 'bg-secondary' }} bg-opacity-10 border border-opacity-25 rounded-pill px-3 py-1.5 fs-7 fw-semibold">
                        {{ $invoice->payment_status }}
                    </span>
                </div>
            </div>

            <!-- Parameters Grid -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Invoice Date</small>
                    <span class="text-white fw-semibold"><i class="bi bi-calendar-event text-primary me-2"></i> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Payment Mode</small>
                    <span class="text-white fw-semibold"><i class="bi bi-wallet2 text-primary me-2"></i> {{ $invoice->payment_mode }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Customer Name / GSTIN</small>
                    <span class="text-white fw-semibold"><i class="bi bi-person text-primary me-2"></i> {{ $invoice->customer->customer_name }}</span>
                    @if($invoice->customer->gst_no)
                        <small class="d-block text-info fw-semibold fw-mono ms-4 mt-0.5">{{ $invoice->customer->gst_no }}</small>
                    @endif
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Vehicle Registration</small>
                    <span class="text-white fw-semibold"><i class="bi bi-car-front text-primary me-2"></i> {{ $invoice->vehicle->registration_no }}</span>
                </div>
            </div>

            <!-- Metadata Creator -->
            <div class="border-top border-secondary border-opacity-30 pt-3">
                <small class="text-white-50">Authorized Billed By: <strong class="text-white">{{ $invoice->creator->name ?? 'System' }}</strong> at {{ $invoice->created_at->format('M d, Y h:i A') }}</small>
            </div>
        </div>
    </div>

    <!-- Labours Items Table -->
    @php
        $labours = $invoice->items->where('type', 'Labour');
        $parts = $invoice->items->where('type', 'Part');
    @endphp

    @if(count($labours) > 0)
        <div class="col-12">
            <div class="glass-card p-4">
                <h6 class="text-warning fw-bold mb-3"><i class="bi bi-person-fill-gear me-2"></i> Billed Labour Services</h6>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0" style="font-size: 0.875rem;">
                        <thead>
                            <tr class="border-secondary text-white-50">
                                <th class="py-2.5">SAC</th>
                                <th>Labour Operation / Service Description</th>
                                <th class="text-end" colspan="2">Fixed Labour Charge</th>
                                <th class="text-end">Discount</th>
                                <th class="text-end">GST %</th>
                                <th class="text-end">CGST Amount</th>
                                <th class="text-end">SGST Amount</th>
                                <th class="text-end">IGST Amount</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="border-secondary text-white-50">
                            @foreach($labours as $lab)
                                <tr class="border-bottom border-secondary border-opacity-30">
                                    <td class="py-2.5 fw-bold text-white fw-mono">{{ $lab->hsn_sac }}</td>
                                    <td>{{ $lab->description }}</td>
                                    <td class="fw-mono text-end" colspan="2">{{ number_format($lab->rate, 2) }}</td>
                                    <td class="fw-mono text-danger text-end">- {{ number_format($lab->discount, 2) }}</td>
                                    <td class="fw-mono text-end">{{ number_format($lab->gst_percentage, 2) }}%</td>
                                    <td class="fw-mono text-end">{{ $lab->cgst_amount > 0 ? number_format($lab->cgst_amount, 2) : '-' }}</td>
                                    <td class="fw-mono text-end">{{ $lab->sgst_amount > 0 ? number_format($lab->sgst_amount, 2) : '-' }}</td>
                                    <td class="fw-mono text-end">{{ $lab->igst_amount > 0 ? number_format($lab->igst_amount, 2) : '-' }}</td>
                                    <td class="text-end fw-bold text-white fw-mono">{{ number_format($lab->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Parts Items Table -->
    @if(count($parts) > 0)
        <div class="col-12">
            <div class="glass-card p-4">
                <h6 class="text-info fw-bold mb-3"><i class="bi bi-box-seam me-2"></i> Billed Spare Parts & Materials</h6>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0" style="font-size: 0.875rem;">
                        <thead>
                            <tr class="border-secondary text-white-50">
                                <th class="py-2.5">HSN</th>
                                <th>Spare Part / Material Description</th>
                                <th class="text-end">Qty Issued</th>
                                <th class="text-end">Rate</th>
                                <th class="text-end">Discount</th>
                                <th class="text-end">GST %</th>
                                <th class="text-end">CGST Amount</th>
                                <th class="text-end">SGST Amount</th>
                                <th class="text-end">IGST Amount</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="border-secondary text-white-50">
                            @foreach($parts as $part)
                                <tr class="border-bottom border-secondary border-opacity-30">
                                    <td class="py-2.5 fw-bold text-white fw-mono">{{ $part->hsn_sac }}</td>
                                    <td>
                                        {{ $part->description }}
                                        @if($part->is_external)
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2 py-0.5 small ms-1" style="font-size: 0.7rem;">External Purchase</span>
                                        @endif
                                    </td>
                                    <td class="fw-mono text-end">{{ number_format($part->quantity, 2) }}</td>
                                    <td class="fw-mono text-end">{{ number_format($part->rate, 2) }}</td>
                                    <td class="fw-mono text-danger text-end">- {{ number_format($part->discount, 2) }}</td>
                                    <td class="fw-mono text-end">{{ number_format($part->gst_percentage, 2) }}%</td>
                                    <td class="fw-mono text-end">{{ $part->cgst_amount > 0 ? number_format($part->cgst_amount, 2) : '-' }}</td>
                                    <td class="fw-mono text-end">{{ $part->sgst_amount > 0 ? number_format($part->sgst_amount, 2) : '-' }}</td>
                                    <td class="fw-mono text-end">{{ $part->igst_amount > 0 ? number_format($part->igst_amount, 2) : '-' }}</td>
                                    <td class="text-end fw-bold text-white fw-mono">{{ number_format($part->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Invoice Summary Estimates -->
    <div class="col-12">
        <div class="row justify-content-end">
            <div class="col-md-5 col-lg-4">
                <div class="glass-card p-4">
                    <h6 class="text-white fw-bold mb-3 border-bottom border-secondary border-opacity-30 pb-2"><i class="bi bi-calculator me-2"></i> Tax Summary</h6>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50">Labour Total:</span>
                        <span class="fw-semibold text-white fw-mono">{{ number_format($invoice->labour_amount, 2) }}</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50">Parts Total:</span>
                        <span class="fw-semibold text-white fw-mono">{{ number_format($invoice->parts_amount, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-danger">
                        <span>Discount Total (-):</span>
                        <span class="fw-semibold fw-mono">- {{ number_format($invoice->discount, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50">Taxable Value:</span>
                        <span class="fw-semibold text-white fw-mono">{{ number_format($invoice->taxable_amount, 2) }}</span>
                    </div>

                    @if($invoice->cgst > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>CGST Value (+):</span>
                            <span class="fw-semibold fw-mono">+ {{ number_format($invoice->cgst, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>SGST Value (+):</span>
                            <span class="fw-semibold fw-mono">+ {{ number_format($invoice->sgst, 2) }}</span>
                        </div>
                    @else
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>IGST Value (+):</span>
                            <span class="fw-semibold fw-mono">+ {{ number_format($invoice->igst, 2) }}</span>
                        </div>
                    @endif

                    @if($invoice->round_off != 0.00)
                        <div class="d-flex justify-content-between mb-2 text-white-50">
                            <span>Round Off:</span>
                            <span class="fw-mono">{{ number_format($invoice->round_off, 2) }}</span>
                        </div>
                    @endif

                    <hr class="border-secondary border-opacity-30">

                    <div class="d-flex justify-content-between align-items-center bg-success bg-opacity-10 p-3 rounded-3 border border-success border-opacity-10">
                        <span class="fw-bold text-success">Grand Total (INR):</span>
                        <span class="fw-bold text-success fs-5 fw-mono">{{ number_format($invoice->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
