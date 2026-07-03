@extends('admin.layouts.app')

@section('title', 'Job Card: ' . $jobCard->job_card_no)

@section('content')
@php
    // Fetch resources self-contained for modals and dropdowns
    $techniciansList = \App\Models\Technician::where('status', 'Active')->get();
    $workMastersList = \App\Models\WorkMaster::where('status', 'Active')->get();

    // Check upstream/downstream statuses
    $existingQuotation = $jobCard->quotations->first();
    $approvedQuotation = $jobCard->quotations->where('status', 'Approved')->first();
    
    $existingConsumption = $jobCard->consumptions->first();
    $approvedConsumption = $jobCard->consumptions->where('status', 'Approved')->first();

    // Progress bar calculation
    $totalWorks = count($jobCard->labours);
    $completedWorks = $jobCard->labours->where('status', 'Completed')->count();
    $progressPercent = $totalWorks > 0 ? round(($completedWorks / $totalWorks) * 100) : 0;
@endphp

<div class="row mb-4 align-items-center">
    <div class="col-md-5 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Job Card Invoice Profile</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Showing details for registered job card: <strong class="text-white">{{ $jobCard->job_card_no }}</strong></p>
    </div>
    <div class="col-md-7 d-flex justify-content-md-end gap-2 mt-3 mt-md-0 flex-wrap">
        <a href="{{ route('admin.job-cards.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back
        </a>

        <!-- Downstream Rule 5: Invoice can be generated ONLY after Consumption becomes APPROVED -->
        @if($jobCard->invoice)
            <a href="{{ route('admin.invoices.show', $jobCard->invoice->id) }}" class="btn btn-outline-success border-success text-success hover-bg-success btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-ruled"></i> View GST Invoice
            </a>
        @elseif($approvedConsumption)
            <a href="{{ route('admin.invoices.create', ['job_card_id' => $jobCard->id]) }}" class="btn btn-success btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-plus"></i> Generate GST Invoice
            </a>
        @endif

        <!-- Downstream Rule 3: Consumption can be created ONLY after Quotation is APPROVED -->
        @if($existingConsumption)
            <a href="{{ route('admin.consumptions.show', $existingConsumption->id) }}" class="btn btn-outline-info border-info text-info hover-bg-info btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                <i class="bi bi-box-arrow-right"></i> View Consumption ({{ $existingConsumption->status }})
            </a>
        @elseif($approvedQuotation)
            <a href="{{ route('admin.consumptions.create', ['job_card_id' => $jobCard->id]) }}" class="btn btn-info btn-sm rounded-pill px-3 py-2 text-dark d-flex align-items-center gap-2 fw-semibold">
                <i class="bi bi-box-arrow-right"></i> Issue Stock (FIFO)
            </a>
        @endif

        <!-- Downstream Rule 1: Quotation can be created ONLY after Job Card status becomes APPROVED -->
        @if($existingQuotation)
            <a href="{{ route('admin.quotations.show', $existingQuotation->id) }}" class="btn btn-outline-warning border-warning text-warning hover-bg-warning btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                <i class="bi bi-chat-square-quote"></i> View Quotation ({{ $existingQuotation->status }})
            </a>
        @elseif($jobCard->status === 'Approved')
            <a href="{{ route('admin.quotations.create', ['job_card_id' => $jobCard->id]) }}" class="btn btn-warning btn-sm rounded-pill px-3 py-2 text-dark d-flex align-items-center gap-2 fw-semibold">
                <i class="bi bi-chat-square-quote"></i> Generate Quotation
            </a>
        @endif

        <a href="{{ route('admin.job-cards.print', $jobCard) }}" target="_blank" class="btn btn-outline-info border-info text-info hover-bg-info btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-printer"></i> Print / PDF
        </a>
        
        <!-- Only allow editing if in Draft/Open state -->
        @if(in_array($jobCard->status, ['Draft', 'Open']))
            <a href="{{ route('admin.job-cards.edit', $jobCard) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
                <i class="bi bi-pencil-square"></i> Edit Card
            </a>
        @endif
    </div>
</div>

<!-- Display messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show bg-success bg-opacity-10 border-success border-opacity-25 text-success rounded-3 mb-4 shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show bg-danger bg-opacity-10 border-danger border-opacity-25 text-danger rounded-3 mb-4 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Header Details Card -->
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50 pb-3 mb-4 flex-wrap gap-3">
                <div>
                    <h5 class="text-white mb-1 fw-bold">{{ $jobCard->job_card_no }}</h5>
                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">Priority: {{ $jobCard->priority }}</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <span class="d-block text-white-50 fs-8">Status</span>
                        @php
                            $badgeClasses = [
                                'Draft' => 'bg-secondary text-white-50 border-secondary',
                                'Open' => 'bg-info text-info border-info',
                                'Assigned' => 'bg-primary text-primary border-primary',
                                'Work In Progress' => 'bg-primary text-primary border-primary',
                                'Waiting For Approval' => 'bg-warning text-warning border-warning',
                                'Approved' => 'bg-success text-success border-success',
                                'Completed' => 'bg-success text-success border-success',
                                'Cancelled' => 'bg-danger text-danger border-danger'
                            ];
                        @endphp
                        <span class="badge {{ $badgeClasses[$jobCard->status] ?? 'bg-secondary' }} bg-opacity-10 border border-opacity-25 rounded-pill px-3 py-1.5 fs-7 fw-semibold">
                            {{ $jobCard->status }}
                        </span>
                    </div>

                    <!-- Workflow Approval Buttons -->
                    @if(in_array($jobCard->status, ['Draft', 'Open', 'Assigned']))
                        <form action="{{ route('admin.job-cards.submit-approval', $jobCard) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark"><i class="bi bi-send-fill me-1"></i> Submit for Approval</button>
                        </form>
                    @endif

                    @if($jobCard->status === 'Waiting For Approval' && Gate::allows('approve-jobcard'))
                        <div class="d-flex gap-1.5">
                            <form action="{{ route('admin.job-cards.approve', $jobCard) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-bold text-dark"><i class="bi bi-check-circle-fill me-1"></i> Approve</button>
                            </form>
                            <form action="{{ route('admin.job-cards.reject', $jobCard) }}" method="POST" class="d-inline">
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
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Job Card Date</small>
                    <span class="text-white fw-semibold"><i class="bi bi-calendar-event text-primary me-2"></i> {{ \Carbon\Carbon::parse($jobCard->job_card_date)->format('M d, Y') }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Expected Delivery</small>
                    <span class="text-white fw-semibold"><i class="bi bi-clock-history text-primary me-2"></i> {{ \Carbon\Carbon::parse($jobCard->expected_delivery_date)->format('M d, Y h:i A') }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Customer Name</small>
                    <span class="text-white fw-semibold"><i class="bi bi-person text-primary me-2"></i> {{ $jobCard->customer->customer_name }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Vehicle Registration</small>
                    <span class="text-white fw-semibold"><i class="bi bi-car-front text-primary me-2"></i> {{ $jobCard->vehicle->registration_no }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Odometer Reading</small>
                    <span class="text-white fw-semibold"><i class="bi bi-speedometer2 text-primary me-2"></i> {{ number_format($jobCard->odometer_reading) }} KM</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Fuel Level</small>
                    <span class="text-white fw-semibold"><i class="bi bi-fuel-pump text-primary me-2"></i> {{ $jobCard->fuel_level }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Service Advisor</small>
                    <span class="text-white fw-semibold"><i class="bi bi-person-workspace text-primary me-2"></i> {{ $jobCard->serviceAdvisor->advisor_name }}</span>
                </div>
                <div class="col-md-3">
                    <small class="text-white-50 d-block fs-7.5 mb-0.5">Lead Technician</small>
                    <span class="text-white fw-semibold"><i class="bi bi-wrench text-primary me-2"></i> {{ $jobCard->technician->employee_name }}</span>
                </div>
            </div>

            <!-- Complaints & Instructions -->
            <div class="row g-3 mb-0">
                <div class="col-md-6">
                    <h6 class="text-primary fw-semibold mb-2"><i class="bi bi-chat-left-text me-2"></i> Complaints</h6>
                    <div class="bg-secondary bg-opacity-10 p-3 rounded-3 border border-secondary border-opacity-20 h-100">
                        <p class="text-white-50 mb-0 small">{{ $jobCard->complaints }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <h6 class="text-primary fw-semibold mb-2"><i class="bi bi-info-circle me-2"></i> Instructions</h6>
                    <div class="bg-secondary bg-opacity-10 p-3 rounded-3 border border-secondary border-opacity-20 h-100">
                        <p class="text-white-50 mb-0 small">{{ $jobCard->customer_instructions ?? 'No specific instructions logged.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Indicator & Labor Services List -->
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h6 class="text-warning fw-bold mb-0"><i class="bi bi-person-fill-gear me-2"></i> Job Card Work Operations Details</h6>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-white-50 small">Progress: <strong class="text-white">{{ $completedWorks }} of {{ $totalWorks }} Completed</strong></span>
                    @if(in_array($jobCard->status, ['Draft', 'Open']))
                        <button type="button" class="btn btn-warning btn-xs rounded-pill px-3 text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#addWorkModal">
                            <i class="bi bi-plus-circle me-1"></i> Add Work Task
                        </button>
                    @endif
                </div>
            </div>

            <!-- Progress bar -->
            <div class="progress bg-dark mb-4 border border-secondary border-opacity-20" style="height: 10px;">
                <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ $progressPercent }}%;" aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="font-size: 0.875rem;">
                    <thead>
                        <tr class="border-secondary text-white-50">
                            <th class="py-2.5">Code</th>
                            <th>Operation Task</th>
                            <th class="text-end" colspan="2">Labour Charge (Fixed)</th>
                            <th class="text-end">Disc</th>
                            <th class="text-end">GST %</th>
                            <th class="text-end">Total</th>
                            <th>Assigned Tech</th>
                            <th>Status</th>
                            @if(Gate::allows('update-work-status') || in_array($jobCard->status, ['Draft', 'Open']))
                                <th class="text-end pe-2">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="border-secondary text-white-50">
                        @forelse($jobCard->labours as $lab)
                            @php
                                $workStatusClasses = [
                                    'Pending' => 'bg-secondary text-white border-secondary',
                                    'Assigned' => 'bg-info text-info border-info',
                                    'Started' => 'bg-primary text-primary border-primary',
                                    'Paused' => 'bg-warning text-warning border-warning',
                                    'Completed' => 'bg-success text-success border-success',
                                    'Cancelled' => 'bg-danger text-danger border-danger'
                                ];
                            @endphp
                            <tr class="border-bottom border-secondary border-opacity-30">
                                <td class="py-2.5 fw-bold text-white fw-mono">{{ $lab->workMaster->work_code ?? 'N/A' }}</td>
                                <td>
                                    <span class="text-white fw-semibold">{{ $lab->workMaster->work_name ?? 'N/A' }}</span>
                                    @if($lab->remarks)
                                        <small class="d-block text-white-50 italic fs-8">Remarks: {{ $lab->remarks }}</small>
                                    @endif
                                    @if($lab->start_time)
                                        <small class="d-block text-white-50 fs-8">Started: {{ \Carbon\Carbon::parse($lab->start_time)->format('h:i A') }} @if($lab->completed_at)| Completed: {{ \Carbon\Carbon::parse($lab->completed_at)->format('h:i A') }} @endif</small>
                                    @endif
                                </td>
                                <td class="fw-mono text-end" colspan="2">{{ number_format($lab->labour_charge, 2) }}</td>
                                <td class="fw-mono text-danger text-end">- {{ number_format($lab->discount, 2) }}</td>
                                <td class="fw-mono text-end">{{ number_format($lab->gst_percentage, 1) }}%</td>
                                <td class="fw-mono text-end text-white fw-bold">{{ number_format($lab->amount, 2) }}</td>
                                <td>
                                    @if($lab->technician)
                                        <span class="text-white"><i class="bi bi-person-fill text-primary"></i> {{ $lab->technician->employee_name }}</span>
                                    @else
                                        <span class="text-white-50 small">Unassigned</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $workStatusClasses[$lab->status] ?? 'bg-secondary' }} bg-opacity-10 border border-opacity-25 rounded-pill px-2.5 py-1 text-uppercase fs-8.5">
                                        {{ $lab->status }}
                                    </span>
                                </td>
                                @if(Gate::allows('update-work-status') || in_array($jobCard->status, ['Draft', 'Open']))
                                    <td class="text-end pe-2">
                                        <div class="d-flex justify-content-end gap-1.5">
                                            <!-- Operational status changes for Assigned Tech or Managers -->
                                            @if(Gate::allows('update-work-status') && !in_array($lab->status, ['Completed', 'Cancelled']))
                                                <!-- If not assigned: show assign button/modal -->
                                                @if($lab->status === 'Pending')
                                                    <button type="button" class="btn btn-outline-info btn-xs py-1 px-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#assignModal{{ $lab->id }}">Assign</button>
                                                @endif

                                                <!-- If Assigned / Pending / Paused: show Start -->
                                                @if(in_array($lab->status, ['Pending', 'Assigned', 'Paused']))
                                                    <form action="{{ route('admin.job-cards.work.status', $lab->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="Started">
                                                        <button type="submit" class="btn btn-outline-primary btn-xs py-1 px-2 rounded-pill">Start</button>
                                                    </form>
                                                @endif

                                                <!-- If Started: show Pause & Complete -->
                                                @if($lab->status === 'Started')
                                                    <form action="{{ route('admin.job-cards.work.status', $lab->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="Paused">
                                                        <button type="submit" class="btn btn-outline-warning btn-xs py-1 px-2 rounded-pill">Pause</button>
                                                    </form>
                                                    <form action="{{ route('admin.job-cards.work.status', $lab->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="Completed">
                                                        <button type="submit" class="btn btn-outline-success btn-xs py-1 px-2 rounded-pill">Complete</button>
                                                    </form>
                                                @endif

                                                <!-- Cancel Option -->
                                                <form action="{{ route('admin.job-cards.work.status', $lab->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Cancel this task operation?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="Cancelled">
                                                    <button type="submit" class="btn btn-outline-danger btn-xs py-1 px-2 rounded-pill">Cancel</button>
                                                </form>
                                            @endif

                                            <!-- Delete Work row (Draft state only) -->
                                            @if(in_array($jobCard->status, ['Draft', 'Open']))
                                                <form action="{{ route('admin.job-cards.work.destroy', $lab->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this work detail?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger border-danger border-opacity-25 btn-xs rounded-circle p-1" title="Delete Task"><i class="bi bi-trash"></i></button>
                                                </form>
                                            @endif
                                        </div>

                                        <!-- Technician assignment modal -->
                                        @if($lab->status === 'Pending')
                                            <div class="modal fade" id="assignModal{{ $lab->id }}" tabindex="-1" aria-labelledby="assignModalLabel{{ $lab->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                                    <div class="modal-content bg-dark border-secondary">
                                                        <div class="modal-header border-secondary border-opacity-50">
                                                            <h6 class="modal-title text-white fw-bold" id="assignModalLabel{{ $lab->id }}">Assign Technician</h6>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{ route('admin.job-cards.work.assign', $lab->id) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <div class="modal-body text-start">
                                                                <div class="mb-3">
                                                                    <label for="technician_id" class="form-label text-white-50 small">Technician <span class="text-danger">*</span></label>
                                                                    <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="technician_id" name="technician_id" required>
                                                                        <option value="" disabled selected>Select Staff</option>
                                                                        @foreach($techniciansList as $tech)
                                                                            <option value="{{ $tech->id }}">{{ $tech->employee_name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer border-secondary border-opacity-50">
                                                                <button type="button" class="btn btn-outline-secondary btn-xs rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-info btn-xs rounded-pill px-3 fw-bold text-dark">Save</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4 text-white-50">No labour operations registered for this job card.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Reserved Materials List -->
    <div class="col-12">
        <div class="glass-card p-4">
            <h6 class="text-info fw-bold mb-3"><i class="bi bi-box-seam me-2"></i> Reserved Spare Parts / Materials</h6>
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0" style="font-size: 0.875rem;">
                    <thead>
                        <tr class="border-secondary text-white-50">
                            <th class="py-2.5">Item Code</th>
                            <th>Item Name</th>
                            <th>Brand</th>
                            <th class="text-end">Reserved Qty</th>
                            <th class="text-end">Unit Rate</th>
                            <th class="text-end pe-2">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="border-secondary text-white-50">
                        @forelse($jobCard->items as $itm)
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
                                <td class="fw-mono text-end text-white">{{ number_format($itm->quantity, 2) }}</td>
                                <td class="fw-mono text-end">{{ number_format($itm->rate, 2) }}</td>
                                <td class="text-end fw-bold text-white fw-mono pe-2">{{ number_format($itm->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-white-50">No spare parts reserved for this job card.</td>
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
                    <h6 class="text-white fw-bold mb-3 border-bottom border-secondary border-opacity-30 pb-2"><i class="bi bi-calculator me-2"></i> Estimates Summary</h6>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50">Labour Total:</span>
                        <span class="fw-semibold text-white fw-mono">{{ number_format($jobCard->labour_total, 2) }}</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50">Parts Total:</span>
                        <span class="fw-semibold text-white fw-mono">{{ number_format($jobCard->parts_total, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-danger">
                        <span>Labour Discount (-):</span>
                        <span class="fw-semibold fw-mono">- {{ number_format($jobCard->discount, 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>GST Total:</span>
                        <span class="fw-semibold fw-mono">+ {{ number_format($jobCard->gst, 2) }}</span>
                    </div>

                    <hr class="border-secondary border-opacity-30">

                    <div class="d-flex justify-content-between align-items-center bg-warning bg-opacity-10 p-3 rounded-3 border border-warning border-opacity-10">
                        <span class="fw-bold text-warning">Grand Total (INR):</span>
                        <span class="fw-bold text-warning fs-5 fw-mono">{{ number_format($jobCard->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Work Detail -->
<div class="modal fade" id="addWorkModal" tabindex="-1" aria-labelledby="addWorkModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary border-opacity-50">
                <h6 class="modal-title text-white fw-bold" id="addWorkModalLabel"><i class="bi bi-plus-circle text-warning me-2"></i> Add Work Detail Operation</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.job-cards.work.store', $jobCard->id) }}" method="POST">
                @csrf
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label for="work_master_id" class="form-label text-white-50 small">Select Service / Labour operation <span class="text-danger">*</span></label>
                        <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="work_master_id" name="work_master_id" required>
                            <option value="" disabled selected>Select Task</option>
                            @foreach($workMastersList as $wm)
                                <option value="{{ $wm->id }}" data-charge="{{ $wm->labour_charge }}" data-gst="{{ $wm->gst_percentage }}">
                                    {{ $wm->work_name }} ({{ $wm->work_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label for="labour_charge" class="form-label text-white-50 small">Labour Charge (Fixed INR) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control bg-dark text-white border-secondary text-end" id="labour_charge" name="labour_charge" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="discount" class="form-label text-white-50 small">Discount Amount</label>
                            <input type="number" step="0.01" class="form-control bg-dark text-white border-secondary text-end" id="discount" name="discount" value="0.00">
                        </div>
                        <div class="col-md-6">
                            <label for="gst_percentage" class="form-label text-white-50 small">GST Percentage (%)</label>
                            <input type="number" step="0.01" class="form-control bg-dark text-white border-secondary text-end" id="gst_percentage" name="gst_percentage" value="18.00">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="technician_id" class="form-label text-white-50 small">Assign Technician</label>
                        <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="technician_id" name="technician_id">
                            <option value="">Leave Unassigned</option>
                            @foreach($techniciansList as $tech)
                                <option value="{{ $tech->id }}">{{ $tech->employee_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="remarks" class="form-label text-white-50 small">Remarks / Task Instructions</label>
                        <input type="text" class="form-control bg-dark text-white border-secondary" id="remarks" name="remarks" placeholder="Enter instructions or remarks...">
                    </div>
                </div>
                <div class="modal-footer border-secondary border-opacity-50">
                    <button type="button" class="btn btn-outline-secondary btn-xs rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning btn-xs rounded-pill px-4 fw-bold text-dark">Add Work Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dynamic pre-fill for labour charge based on selection
    const workSelect = document.getElementById('work_master_id');
    const chargeInput = document.getElementById('labour_charge');
    const gstInput = document.getElementById('gst_percentage');

    if (workSelect) {
        workSelect.addEventListener('change', function() {
            const selectedOption = workSelect.options[workSelect.selectedIndex];
            if (selectedOption) {
                chargeInput.value = selectedOption.getAttribute('data-charge') || '';
                gstInput.value = selectedOption.getAttribute('data-gst') || '18.00';
            }
        });
    }
});
</script>
@endsection
