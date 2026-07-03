@extends('admin.layouts.app')

@section('title', 'ERP Dashboard')

@section('content')
<!-- Page Header -->
<div class="row mb-4 align-items-center">
    <div class="col-md-7 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Enterprise Resource Dashboard</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Workshop Operations Control. Real-time control dashboard for gate logs, stocks, job cards, and invoices.</p>
    </div>
    <div class="col-md-5 d-flex justify-content-md-end align-items-center gap-2">
        <span class="text-white-50 fs-7 d-none d-sm-inline"><i class="bi bi-cpu-fill me-1 text-primary animate-pulse"></i> ERP System Status: <span class="text-success fw-bold">Online</span></span>
        <button class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2" onclick="window.location.reload();">
            <i class="bi bi-arrow-clockwise"></i> Refresh Stats
        </button>
    </div>
</div>

<!-- ================= 13 KPI CARD GRID ================= -->
<div class="row g-3 mb-4">
    <!-- Card 1: Total Inventory Asset Value -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="glass-card p-3 border border-success border-opacity-10 bg-success bg-opacity-5 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Asset Valuation (FIFO)</span>
                    <h4 class="mb-0 text-success fw-bold fw-mono mt-1">₹{{ number_format($totalInventoryValue, 2) }}</h4>
                </div>
                <div class="bg-success bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center text-success" style="width: 44px; height: 44px;">
                    <i class="bi bi-currency-rupee fs-5"></i>
                </div>
            </div>
            <small class="text-white-50 fs-8"><i class="bi bi-graph-up-arrow me-1"></i> Cumulative value of remaining stock</small>
        </div>
    </div>

    <!-- Card 2: Total Items -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="glass-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Total Items</span>
                    <h4 class="mb-0 text-white fw-bold fw-mono mt-1">{{ $totalItems }}</h4>
                </div>
                <div class="bg-primary bg-opacity-15 rounded-circle p-2 d-flex align-items-center justify-content-center text-primary" style="width: 36px; height: 36px;">
                    <i class="bi bi-box-seam fs-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Total Current Stock -->
    <div class="col-6 col-md-3 col-lg-2.5">
        <div class="glass-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Total Current Stock</span>
                    <h4 class="mb-0 text-white fw-bold fw-mono mt-1">{{ number_format($totalCurrentStock) }} Qty</h4>
                </div>
                <div class="bg-info bg-opacity-15 rounded-circle p-2 d-flex align-items-center justify-content-center text-info" style="width: 36px; height: 36px;">
                    <i class="bi bi-boxes fs-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 4: Low Stock Items -->
    <div class="col-6 col-md-3 col-lg-2.2">
        <div class="glass-card p-3 border border-warning border-opacity-15 bg-warning bg-opacity-5 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Low Stock</span>
                    <h4 class="mb-0 text-warning fw-bold fw-mono mt-1">{{ $lowStockCount }} Items</h4>
                </div>
                <div class="bg-warning bg-opacity-15 rounded-circle p-2 d-flex align-items-center justify-content-center text-warning" style="width: 36px; height: 36px;">
                    <i class="bi bi-exclamation-triangle fs-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 5: Out of Stock Items -->
    <div class="col-6 col-md-3 col-lg-2.3">
        <div class="glass-card p-3 border border-danger border-opacity-15 bg-danger bg-opacity-5 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Out of Stock</span>
                    <h4 class="mb-0 text-danger fw-bold fw-mono mt-1">{{ $outOfStockCount }} Items</h4>
                </div>
                <div class="bg-danger bg-opacity-15 rounded-circle p-2 d-flex align-items-center justify-content-center text-danger" style="width: 36px; height: 36px;">
                    <i class="bi bi-x-circle fs-6"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Card 6: Total Vendors -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="glass-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Vendors</span>
                    <h4 class="mb-0 text-white fw-bold fw-mono mt-1">{{ $totalVendors }}</h4>
                </div>
                <div class="bg-secondary bg-opacity-25 rounded-circle p-2 d-flex align-items-center justify-content-center text-white-50" style="width: 36px; height: 36px;">
                    <i class="bi bi-building fs-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 7: Total Customers -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="glass-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Customers</span>
                    <h4 class="mb-0 text-white fw-bold fw-mono mt-1">{{ $totalCustomers }}</h4>
                </div>
                <div class="bg-secondary bg-opacity-25 rounded-circle p-2 d-flex align-items-center justify-content-center text-white-50" style="width: 36px; height: 36px;">
                    <i class="bi bi-person-badge fs-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 8: Total Vehicles -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="glass-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Vehicles</span>
                    <h4 class="mb-0 text-white fw-bold fw-mono mt-1">{{ $totalVehicles }}</h4>
                </div>
                <div class="bg-secondary bg-opacity-25 rounded-circle p-2 d-flex align-items-center justify-content-center text-white-50" style="width: 36px; height: 36px;">
                    <i class="bi bi-truck fs-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 9: Today's Inward -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="glass-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Today's Inwards</span>
                    <h4 class="mb-0 text-white fw-bold fw-mono mt-1">{{ $todayInwardsCount }}</h4>
                </div>
                <div class="bg-info bg-opacity-15 rounded-circle p-2 d-flex align-items-center justify-content-center text-info" style="width: 36px; height: 36px;">
                    <i class="bi bi-box-arrow-in-right fs-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 10: Today's Consumption -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="glass-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Today's Issued</span>
                    <h4 class="mb-0 text-white fw-bold fw-mono mt-1">{{ $todayConsumptionsCount }}</h4>
                </div>
                <div class="bg-info bg-opacity-15 rounded-circle p-2 d-flex align-items-center justify-content-center text-info" style="width: 36px; height: 36px;">
                    <i class="bi bi-box-arrow-right fs-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 11: Today's Job Cards -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="glass-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Today's Job Cards</span>
                    <h4 class="mb-0 text-white fw-bold fw-mono mt-1">{{ $todayJobCardsCount }}</h4>
                </div>
                <div class="bg-warning bg-opacity-15 rounded-circle p-2 d-flex align-items-center justify-content-center text-warning" style="width: 36px; height: 36px;">
                    <i class="bi bi-card-checklist fs-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 12: Pending Quotations -->
    <div class="col-6 col-md-6 col-lg-3">
        <div class="glass-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Pending Quotations</span>
                    <h4 class="mb-0 text-white fw-bold fw-mono mt-1">{{ $pendingQuotationsCount }}</h4>
                </div>
                <div class="bg-warning bg-opacity-15 rounded-circle p-2 d-flex align-items-center justify-content-center text-warning" style="width: 36px; height: 36px;">
                    <i class="bi bi-hourglass-split fs-6"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 13: Completed Jobs -->
    <div class="col-6 col-md-6 col-lg-3">
        <div class="glass-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 d-block fs-8 text-uppercase">Completed Repair Orders</span>
                    <h4 class="mb-0 text-white fw-bold fw-mono mt-1">{{ $completedJobsCount }}</h4>
                </div>
                <div class="bg-success bg-opacity-15 rounded-circle p-2 d-flex align-items-center justify-content-center text-success" style="width: 36px; height: 36px;">
                    <i class="bi bi-check2-all fs-6"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= CHARTS GRID SECTION ================= -->
<div class="row g-4 mb-4">
    <!-- Chart 1: Monthly Purchases -->
    <div class="col-12 col-lg-6">
        <div class="glass-card p-4">
            <h6 class="text-white fw-bold mb-3"><i class="bi bi-graph-up text-primary me-2"></i> Monthly Purchase Procurement (INR)</h6>
            <div style="height: 240px; position: relative;">
                <canvas id="monthlyPurchaseChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 2: Monthly Consumption -->
    <div class="col-12 col-lg-6">
        <div class="glass-card p-4">
            <h6 class="text-white fw-bold mb-3"><i class="bi bi-graph-up text-info me-2"></i> Monthly Material Consumptions (Units Issued)</h6>
            <div style="height: 240px; position: relative;">
                <canvas id="monthlyConsumptionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 3: Top 10 Fast Moving Items -->
    <div class="col-12 col-lg-7">
        <div class="glass-card p-4">
            <h6 class="text-white fw-bold mb-3"><i class="bi bi-activity text-warning me-2"></i> Top 10 Fast Moving Materials (FIFO Consumption)</h6>
            <div style="height: 280px; position: relative;">
                <canvas id="fastMovingChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 4: Top Vendors -->
    <div class="col-12 col-lg-5">
        <div class="glass-card p-4">
            <h6 class="text-white fw-bold mb-3"><i class="bi bi-pie-chart text-success me-2"></i> Top Vendors Breakdown (Procurement Share)</h6>
            <div style="height: 280px; position: relative;">
                <canvas id="topVendorsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ================= TABLES & TIMELINE ROW ================= -->
<div class="row g-4">
    <!-- Dynamic tabbed tables list -->
    <div class="col-12 col-xl-8">
        <div class="glass-card p-4 h-100">
            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs border-secondary border-opacity-30 mb-4" id="dashboardTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active bg-transparent text-white border-0 border-bottom border-2 border-primary fw-bold" id="latest-inwards-tab" data-bs-toggle="tab" data-bs-target="#latest-inwards-content" type="button" role="tab" aria-controls="latest-inwards-content" aria-selected="true">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Latest Inwards
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link bg-transparent text-white-50 border-0 fw-bold hover-text-white" id="latest-jobcards-tab" data-bs-toggle="tab" data-bs-target="#latest-jobcards-content" type="button" role="tab" aria-controls="latest-jobcards-content" aria-selected="false">
                        <i class="bi bi-card-checklist me-1"></i> Job Cards
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link bg-transparent text-white-50 border-0 fw-bold hover-text-white" id="low-stock-tab" data-bs-toggle="tab" data-bs-target="#low-stock-content" type="button" role="tab" aria-controls="low-stock-content" aria-selected="false">
                        <i class="bi bi-shield-fill-exclamation me-1"></i> Low Stock
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link bg-transparent text-white-50 border-0 fw-bold hover-text-white" id="pending-quotations-tab" data-bs-toggle="tab" data-bs-target="#pending-quotations-content" type="button" role="tab" aria-controls="pending-quotations-content" aria-selected="false">
                        <i class="bi bi-chat-square-quote me-1"></i> Pending Quotes
                    </button>
                </li>
            </ul>

            <!-- Tabs Content -->
            <div class="tab-content" id="dashboardTabsContent">
                <!-- Tab 1: Latest Inwards -->
                <div class="tab-pane fade show active" id="latest-inwards-content" role="tabpanel" aria-labelledby="latest-inwards-tab">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-white-50 border-secondary" style="font-size: 0.85rem;">
                                    <th class="ps-2">Inward No</th>
                                    <th>Vendor</th>
                                    <th>Purpose</th>
                                    <th>Date</th>
                                    <th class="text-end">Value</th>
                                </tr>
                            </thead>
                            <tbody class="border-secondary text-white-50" style="font-size: 0.85rem;">
                                @forelse($latestInwards as $inw)
                                    <tr class="border-bottom border-secondary border-opacity-30">
                                        <td class="py-2.5 ps-2 fw-bold text-white fw-mono">{{ $inw->inward_no }}</td>
                                        <td>{{ $inw->vendor->company_name }}</td>
                                        <td>
                                            <span class="badge {{ $inw->inward_purpose === 'Stock' ? 'bg-secondary' : 'bg-info bg-opacity-10 text-info border-info border-opacity-25' }} rounded-pill px-2.5 py-0.5" style="font-size: 0.72rem;">
                                                {{ $inw->inward_purpose }}
                                            </span>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($inw->inward_date)->format('M d, Y') }}</td>
                                        <td class="text-end fw-bold text-warning fw-mono">₹{{ number_format($inw->total_amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-white-50">No inwards received.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 2: Latest Job Cards -->
                <div class="tab-pane fade" id="latest-jobcards-content" role="tabpanel" aria-labelledby="latest-jobcards-tab">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-white-50 border-secondary" style="font-size: 0.85rem;">
                                    <th class="ps-2">Job Card No</th>
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>Status</th>
                                    <th class="text-end">Est. Total</th>
                                </tr>
                            </thead>
                            <tbody class="border-secondary text-white-50" style="font-size: 0.85rem;">
                                @forelse($latestJobCards as $jc)
                                    <tr class="border-bottom border-secondary border-opacity-30">
                                        <td class="py-2.5 ps-2 fw-bold text-white fw-mono">
                                            <a href="{{ route('admin.job-cards.show', $jc->id) }}" class="text-info text-decoration-none">{{ $jc->job_card_no }}</a>
                                        </td>
                                        <td>{{ $jc->customer->customer_name }}</td>
                                        <td class="fw-mono">{{ $jc->vehicle->registration_no }}</td>
                                        <td>
                                            <span class="badge bg-secondary rounded-pill px-2.5 py-0.5" style="font-size: 0.72rem;">{{ $jc->status }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-warning fw-mono">₹{{ number_format($jc->grand_total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-white-50">No job cards opened.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 3: Low Stock Items -->
                <div class="tab-pane fade" id="low-stock-content" role="tabpanel" aria-labelledby="low-stock-tab">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-white-50 border-secondary" style="font-size: 0.85rem;">
                                    <th class="ps-2">Item Code</th>
                                    <th>Item Name</th>
                                    <th>Brand</th>
                                    <th class="text-end">Min Stock</th>
                                    <th class="text-end">Current Stock</th>
                                </tr>
                            </thead>
                            <tbody class="border-secondary text-white-50" style="font-size: 0.85rem;">
                                @forelse($lowStockItems as $item)
                                    <tr class="border-bottom border-secondary border-opacity-30">
                                        <td class="py-2.5 ps-2 fw-bold text-white fw-mono">{{ $item->item_code }}</td>
                                        <td>{{ $item->item_name }}</td>
                                        <td>{{ $item->brand }}</td>
                                        <td class="text-end fw-mono">{{ number_format($item->minimum_stock, 2) }}</td>
                                        <td class="text-end fw-bold text-danger fw-mono">{{ number_format($item->current_stock, 2) }} {{ $item->unit }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-success fw-semibold">All items are at optimal stock levels.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 4: Pending Quotations -->
                <div class="tab-pane fade" id="pending-quotations-content" role="tabpanel" aria-labelledby="pending-quotations-tab">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-white-50 border-secondary" style="font-size: 0.85rem;">
                                    <th class="ps-2">Quote No</th>
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>Valid Until</th>
                                    <th class="text-end">Grand Total</th>
                                </tr>
                            </thead>
                            <tbody class="border-secondary text-white-50" style="font-size: 0.85rem;">
                                @forelse($pendingQuotations as $qut)
                                    <tr class="border-bottom border-secondary border-opacity-30">
                                        <td class="py-2.5 ps-2 fw-bold text-white fw-mono">
                                            <a href="{{ route('admin.quotations.show', $qut->id) }}" class="text-info text-decoration-none">{{ $qut->quotation_no }}</a>
                                        </td>
                                        <td>{{ $qut->customer->customer_name }}</td>
                                        <td class="fw-mono">{{ $qut->vehicle->registration_no }}</td>
                                        <td>{{ \Carbon\Carbon::parse($qut->valid_until)->format('M d, Y') }}</td>
                                        <td class="text-end fw-bold text-warning fw-mono">₹{{ number_format($qut->grand_total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-white-50">No pending quotations.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities Feed Timeline -->
    <div class="col-12 col-xl-4">
        <div class="glass-card p-4 h-100">
            <h5 class="text-white fw-bold mb-4"><i class="bi bi-clock-history text-primary me-2"></i> Recent Activities</h5>
            <div class="d-flex flex-column gap-3.5" style="max-height: 480px; overflow-y: auto; padding-right: 5px;">
                @forelse($recentActivities as $act)
                    <div class="d-flex align-items-start gap-3 p-2 rounded hover-bg-secondary bg-opacity-5">
                        <div class="rounded-circle p-2 bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center {{ $act->color }}" style="width: 38px; height: 38px; flex-shrink: 0;">
                            <i class="bi {{ $act->icon }} fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-0.5">
                                <span class="fw-semibold text-white fs-7.5">{{ $act->title }}</span>
                                <small class="text-white-50 fs-8">{{ $act->time->diffForHumans() }}</small>
                            </div>
                            <p class="text-white-50 mb-0 small" style="font-size: 0.8rem;">{{ $act->desc }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-white-50">
                        No transactions registered yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Styling constants for dark-mode charts
    const chartGridColor = 'rgba(255, 255, 255, 0.05)';
    const chartLabelColor = '#94a3b8';
    
    // --- Chart 1: Monthly Purchases ---
    const purchaseMonths = {!! json_encode($monthlyPurchases->pluck('month')) !!};
    const purchaseTotals = {!! json_encode($monthlyPurchases->pluck('total')) !!};
    
    new Chart(document.getElementById('monthlyPurchaseChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: purchaseMonths.length > 0 ? purchaseMonths : ['No Data'],
            datasets: [{
                label: 'Procurement (INR)',
                data: purchaseTotals.length > 0 ? purchaseTotals : [0],
                backgroundColor: 'rgba(99, 102, 241, 0.85)', // primary gradient imitation
                borderWidth: 0,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: chartGridColor }, ticks: { color: chartLabelColor } },
                y: { grid: { color: chartGridColor }, ticks: { color: chartLabelColor } }
            }
        }
    });

    // --- Chart 2: Monthly Consumption ---
    const consumptionMonths = {!! json_encode($monthlyConsumptions->pluck('month')) !!};
    const consumptionTotals = {!! json_encode($monthlyConsumptions->pluck('total')) !!};

    new Chart(document.getElementById('monthlyConsumptionChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: consumptionMonths.length > 0 ? consumptionMonths : ['No Data'],
            datasets: [{
                label: 'Units Consumed',
                data: consumptionTotals.length > 0 ? consumptionTotals : [0],
                borderColor: '#22d3ee', // info
                backgroundColor: 'rgba(34, 211, 238, 0.05)',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#22d3ee'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: chartGridColor }, ticks: { color: chartLabelColor } },
                y: { grid: { color: chartGridColor }, ticks: { color: chartLabelColor } }
            }
        }
    });

    // --- Chart 3: Top 10 Fast Moving Items ---
    const fastMovingNames = {!! json_encode($fastMovingItems->pluck('name')) !!};
    const fastMovingTotals = {!! json_encode($fastMovingItems->pluck('total')) !!};

    new Chart(document.getElementById('fastMovingChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: fastMovingNames.length > 0 ? fastMovingNames : ['No Data'],
            datasets: [{
                label: 'Consumed Qty',
                data: fastMovingTotals.length > 0 ? fastMovingTotals : [0],
                backgroundColor: '#fbbf24', // warning
                borderWidth: 0,
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: chartGridColor }, ticks: { color: chartLabelColor } },
                y: { grid: { display: false }, ticks: { color: chartLabelColor } }
            }
        }
    });

    // --- Chart 4: Top Vendors ---
    const vendorNames = {!! json_encode($topVendors->pluck('name')) !!};
    const vendorTotals = {!! json_encode($topVendors->pluck('total')) !!};

    new Chart(document.getElementById('topVendorsChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: vendorNames.length > 0 ? vendorNames : ['No Data'],
            datasets: [{
                data: vendorTotals.length > 0 ? vendorTotals : [1],
                backgroundColor: [
                    '#6366f1', // primary
                    '#22d3ee', // info
                    '#fbbf24', // warning
                    '#34d399', // success
                    '#f43f5e'  // danger
                ],
                borderWidth: 2,
                borderColor: '#111420'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'right',
                    labels: { color: '#bbb', font: { size: 9.5 } }
                }
            },
            cutout: '70%'
        }
    });

    // Custom tab toggle script to swap text color styles correctly
    const triggerTabList = [].slice.call(document.querySelectorAll('#dashboardTabs button'));
    triggerTabList.forEach(function (triggerEl) {
        triggerEl.addEventListener('click', function (event) {
            event.preventDefault();
            // Remove active classes from all links
            triggerTabList.forEach(el => {
                el.classList.remove('active', 'border-bottom', 'border-2', 'border-primary');
                el.classList.add('text-white-50');
            });
            // Add active classes to current
            this.classList.add('active', 'border-bottom', 'border-2', 'border-primary');
            this.classList.remove('text-white-50');
        });
    });
});
</script>
@endsection
