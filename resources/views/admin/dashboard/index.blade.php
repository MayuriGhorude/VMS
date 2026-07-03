@extends('admin.layouts.app')

@section('title', 'ERP Dashboard')

@section('content')
<!-- Page Header -->
<div class="row mb-4 align-items-center">
    <div class="col-md-7 mb-3 mb-md-0">
        <h4 class="mb-1 fw-bold">Enterprise Resource Dashboard</h4>
        <p class="text-secondary mb-0" style="font-size: 0.85rem;">Real-time workshop, inventory control, billing status, and core operations analytics.</p>
    </div>
    <div class="col-md-5 d-flex justify-content-md-end align-items-center gap-2">
        <span class="text-secondary fs-7 d-none d-sm-inline">
            <span class="spinner-grow spinner-grow-sm text-success me-1" role="status" style="width: 0.65rem; height: 0.65rem;"></span>
            System Status: <span class="text-success fw-bold">Online</span>
        </span>
        <button class="btn btn-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2" onclick="window.location.reload();">
            <i class="bi bi-arrow-clockwise"></i> Refresh Stats
        </button>
    </div>
</div>

<!-- ================= KPI CARDS GRID ================= -->
<div class="row g-3 mb-4">
    <!-- Card 1: Total Inventory Asset Value -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card p-3 border-start border-success border-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Asset Valuation (FIFO)</span>
                    <h3 class="mb-0 text-success fw-bold mt-1">₹{{ number_format($totalInventoryValue, 2) }}</h3>
                </div>
                <div class="bg-success bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center text-success" style="width: 44px; height: 44px;">
                    <i class="bi bi-currency-rupee fs-4"></i>
                </div>
            </div>
            <div class="mt-2">
                <small class="text-secondary fs-8"><i class="bi bi-graph-up-arrow me-1 text-success"></i> Cumulative value of remaining stock</small>
            </div>
        </div>
    </div>

    <!-- Card 2: Total Items -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card p-3 border-start border-primary border-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Total Items</span>
                    <h3 class="mb-0 fw-bold mt-1">{{ $totalItems }}</h3>
                </div>
                <div class="bg-primary bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center text-primary" style="width: 36px; height: 36px;">
                    <i class="bi bi-box-seam fs-5"></i>
                </div>
            </div>
            <div class="mt-2">
                <small class="text-secondary fs-8">Active items</small>
            </div>
        </div>
    </div>

    <!-- Card 3: Total Current Stock -->
    <div class="col-6 col-md-3 col-lg-2.5">
        <div class="card p-3 border-start border-info border-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Current Stock</span>
                    <h3 class="mb-0 fw-bold mt-1">{{ number_format($totalCurrentStock) }}</h3>
                </div>
                <div class="bg-info bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center text-info" style="width: 36px; height: 36px;">
                    <i class="bi bi-boxes fs-5"></i>
                </div>
            </div>
            <div class="mt-2">
                <small class="text-secondary fs-8">Units in inventory</small>
            </div>
        </div>
    </div>

    <!-- Card 4: Low Stock Items -->
    <div class="col-6 col-md-3 col-lg-2.2">
        <div class="card p-3 border-start border-warning border-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Low Stock</span>
                    <h3 class="mb-0 text-warning fw-bold mt-1">{{ $lowStockCount }}</h3>
                </div>
                <div class="bg-warning bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center text-warning" style="width: 36px; height: 36px;">
                    <i class="bi bi-exclamation-triangle fs-5"></i>
                </div>
            </div>
            <div class="mt-2">
                <small class="text-secondary fs-8">Items below limit</small>
            </div>
        </div>
    </div>

    <!-- Card 5: Out of Stock Items -->
    <div class="col-6 col-md-3 col-lg-2.3">
        <div class="card p-3 border-start border-danger border-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Out of Stock</span>
                    <h3 class="mb-0 text-danger fw-bold mt-1">{{ $outOfStockCount }}</h3>
                </div>
                <div class="bg-danger bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center text-danger" style="width: 36px; height: 36px;">
                    <i class="bi bi-x-circle fs-5"></i>
                </div>
            </div>
            <div class="mt-2">
                <small class="text-secondary fs-8">Reorder required</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Card 6: Total Vendors -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Vendors</span>
                    <h4 class="mb-0 fw-bold mt-1">{{ $totalVendors }}</h4>
                </div>
                <div class="bg-secondary bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center text-secondary" style="width: 36px; height: 36px;">
                    <i class="bi bi-building fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 7: Total Customers -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Customers</span>
                    <h4 class="mb-0 fw-bold mt-1">{{ $totalCustomers }}</h4>
                </div>
                <div class="bg-secondary bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center text-secondary" style="width: 36px; height: 36px;">
                    <i class="bi bi-person-badge fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 8: Total Vehicles -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Vehicles</span>
                    <h4 class="mb-0 fw-bold mt-1">{{ $totalVehicles }}</h4>
                </div>
                <div class="bg-secondary bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center text-secondary" style="width: 36px; height: 36px;">
                    <i class="bi bi-car-front-fill fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 9: Today's Inward -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Today Inwards</span>
                    <h4 class="mb-0 fw-bold mt-1">{{ $todayInwardsCount }}</h4>
                </div>
                <div class="bg-primary bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center text-primary" style="width: 36px; height: 36px;">
                    <i class="bi bi-box-arrow-in-right fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 10: Today's Consumption -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Today Issued</span>
                    <h4 class="mb-0 fw-bold mt-1">{{ $todayConsumptionsCount }}</h4>
                </div>
                <div class="bg-info bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center text-info" style="width: 36px; height: 36px;">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 11: Today's Job Cards -->
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Today Job Cards</span>
                    <h4 class="mb-0 fw-bold mt-1">{{ $todayJobCardsCount }}</h4>
                </div>
                <div class="bg-warning bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center text-warning" style="width: 36px; height: 36px;">
                    <i class="bi bi-file-earmark-spreadsheet fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 12: Pending Quotations -->
    <div class="col-6 col-md-6 col-lg-3">
        <div class="card p-3 h-100 border-start border-warning border-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Pending Approval Quotes</span>
                    <h4 class="mb-0 text-warning fw-bold mt-1">{{ $pendingQuotationsCount }}</h4>
                </div>
                <div class="bg-warning bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center text-warning" style="width: 38px; height: 38px;">
                    <i class="bi bi-hourglass-split fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 13: Completed Jobs -->
    <div class="col-6 col-md-6 col-lg-3">
        <div class="card p-3 h-100 border-start border-success border-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary d-block fs-8 text-uppercase fw-semibold">Completed Orders</span>
                    <h4 class="mb-0 text-success fw-bold mt-1">{{ $completedJobsCount }}</h4>
                </div>
                <div class="bg-success bg-opacity-10 rounded-circle p-2.5 d-flex align-items-center justify-content-center text-success" style="width: 38px; height: 38px;">
                    <i class="bi bi-check-circle fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= CHARTS GRID SECTION ================= -->
<div class="row g-4 mb-4">
    <!-- Chart 1: Monthly Purchases -->
    <div class="col-12 col-lg-6">
        <div class="card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-graph-up text-primary me-2"></i> Monthly Purchases (INR)</h6>
            <div style="height: 240px; position: relative;">
                <canvas id="monthlyPurchaseChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 2: Monthly Consumption -->
    <div class="col-12 col-lg-6">
        <div class="card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-graph-up text-info me-2"></i> Monthly Material Consumptions (Units)</h6>
            <div style="height: 240px; position: relative;">
                <canvas id="monthlyConsumptionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 3: Top 10 Fast Moving Items -->
    <div class="col-12 col-lg-7">
        <div class="card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-activity text-warning me-2"></i> Fast Moving Materials (Consumption Qty)</h6>
            <div style="height: 280px; position: relative;">
                <canvas id="fastMovingChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart 4: Top Vendors -->
    <div class="col-12 col-lg-5">
        <div class="card p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart text-success me-2"></i> Top Vendors Breakdown</h6>
            <div style="height: 280px; position: relative;">
                <canvas id="topVendorsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ================= TABLES & TIMELINE ROW ================= -->
<div class="row g-4">
    <!-- Tabbed Tables List -->
    <div class="col-12 col-xl-8">
        <div class="card p-4 h-100">
            <!-- Tabs Navigation -->
            <ul class="nav nav-pills mb-4 gap-2 bg-body-tertiary p-1.5 rounded-3" id="dashboardTabs" role="tablist" style="width: fit-content;">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill px-3 py-1.5 fw-semibold" id="latest-inwards-tab" data-bs-toggle="tab" data-bs-target="#latest-inwards-content" type="button" role="tab" aria-controls="latest-inwards-content" aria-selected="true">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Latest Inwards
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1.5 fw-semibold text-secondary" id="latest-jobcards-tab" data-bs-toggle="tab" data-bs-target="#latest-jobcards-content" type="button" role="tab" aria-controls="latest-jobcards-content" aria-selected="false">
                        <i class="bi bi-card-checklist me-1"></i> Job Cards
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1.5 fw-semibold text-secondary" id="low-stock-tab" data-bs-toggle="tab" data-bs-target="#low-stock-content" type="button" role="tab" aria-controls="low-stock-content" aria-selected="false">
                        <i class="bi bi-shield-fill-exclamation me-1"></i> Low Stock
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1.5 fw-semibold text-secondary" id="pending-quotations-tab" data-bs-toggle="tab" data-bs-target="#pending-quotations-content" type="button" role="tab" aria-controls="pending-quotations-content" aria-selected="false">
                        <i class="bi bi-chat-square-quote me-1"></i> Pending Quotes
                    </button>
                </li>
            </ul>

            <!-- Tabs Content -->
            <div class="tab-content" id="dashboardTabsContent">
                <!-- Tab 1: Latest Inwards -->
                <div class="tab-pane fade show active" id="latest-inwards-content" role="tabpanel" aria-labelledby="latest-inwards-tab">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Inward No</th>
                                    <th>Vendor</th>
                                    <th>Purpose</th>
                                    <th>Date</th>
                                    <th class="text-end">Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestInwards as $inw)
                                    <tr>
                                        <td class="fw-bold text-primary">{{ $inw->inward_no }}</td>
                                        <td>{{ $inw->vendor->company_name }}</td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $inw->inward_purpose }}
                                            </span>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($inw->inward_date)->format('M d, Y') }}</td>
                                        <td class="text-end fw-bold text-primary">₹{{ number_format($inw->total_amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-secondary">No inwards received.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 2: Latest Job Cards -->
                <div class="tab-pane fade" id="latest-jobcards-content" role="tabpanel" aria-labelledby="latest-jobcards-tab">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Job Card No</th>
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>Status</th>
                                    <th class="text-end">Est. Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestJobCards as $jc)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.job-cards.show', $jc->id) }}" class="fw-bold text-primary text-decoration-none">{{ $jc->job_card_no }}</a>
                                        </td>
                                        <td>{{ $jc->customer->customer_name }}</td>
                                        <td><span class="badge bg-secondary">{{ $jc->vehicle->registration_no }}</span></td>
                                        <td>
                                            @if($jc->status === 'Approved')
                                                <span class="badge bg-success">Approved</span>
                                            @elseif($jc->status === 'Pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $jc->status }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold text-primary">₹{{ number_format($jc->grand_total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-secondary">No job cards opened.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 3: Low Stock Items -->
                <div class="tab-pane fade" id="low-stock-content" role="tabpanel" aria-labelledby="low-stock-tab">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Item Code</th>
                                    <th>Item Name</th>
                                    <th>Brand</th>
                                    <th class="text-end">Min Stock</th>
                                    <th class="text-end">Current Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowStockItems as $item)
                                    <tr>
                                        <td class="fw-bold text-primary">{{ $item->item_code }}</td>
                                        <td>{{ $item->item_name }}</td>
                                        <td>{{ $item->brand }}</td>
                                        <td class="text-end">{{ number_format($item->minimum_stock, 2) }}</td>
                                        <td class="text-end fw-bold text-danger">{{ number_format($item->current_stock, 2) }} {{ $item->unit }}</td>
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
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Quote No</th>
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>Valid Until</th>
                                    <th class="text-end">Grand Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingQuotations as $qut)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.quotations.show', $qut->id) }}" class="fw-bold text-primary text-decoration-none">{{ $qut->quotation_no }}</a>
                                        </td>
                                        <td>{{ $qut->customer->customer_name }}</td>
                                        <td><span class="badge bg-secondary">{{ $qut->vehicle->registration_no }}</span></td>
                                        <td>{{ \Carbon\Carbon::parse($qut->valid_until)->format('M d, Y') }}</td>
                                        <td class="text-end fw-bold text-primary">₹{{ number_format($qut->grand_total, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-secondary">No pending quotations.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities Timeline Feed -->
    <div class="col-12 col-xl-4">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-4"><i class="bi bi-clock-history text-primary me-2"></i> Recent Activities</h5>
            <div class="d-flex flex-column gap-3" style="max-height: 480px; overflow-y: auto; padding-right: 5px;">
                @forelse($recentActivities as $act)
                    <div class="d-flex align-items-start gap-3 p-2 rounded hover-bg-light">
                        <div class="rounded-circle p-2 bg-body-secondary d-flex align-items-center justify-content-center {{ $act->color }}" style="width: 38px; height: 38px; flex-shrink: 0;">
                            <i class="bi {{ $act->icon }} fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-0.5">
                                <span class="fw-semibold fs-7.5">{{ $act->title }}</span>
                                <small class="text-secondary fs-8">{{ $act->time->diffForHumans() }}</small>
                            </div>
                            <p class="text-secondary mb-0 small" style="font-size: 0.8rem;">{{ $act->desc }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-secondary">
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
    
    function getThemeColors() {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        return {
            gridColor: isDark ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.05)',
            labelColor: isDark ? '#94a3b8' : '#64748b'
        };
    }

    let colors = getThemeColors();
    
    // --- Chart 1: Monthly Purchases ---
    const purchaseMonths = {!! json_encode($monthlyPurchases->pluck('month')) !!};
    const purchaseTotals = {!! json_encode($monthlyPurchases->pluck('total')) !!};
    
    const purchaseChart = new Chart(document.getElementById('monthlyPurchaseChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: purchaseMonths.length > 0 ? purchaseMonths : ['No Data'],
            datasets: [{
                label: 'Procurement (INR)',
                data: purchaseTotals.length > 0 ? purchaseTotals : [0],
                backgroundColor: '#2563eb', 
                borderWidth: 0,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: colors.gridColor }, ticks: { color: colors.labelColor } },
                y: { grid: { color: colors.gridColor }, ticks: { color: colors.labelColor } }
            }
        }
    });

    // --- Chart 2: Monthly Consumption ---
    const consumptionMonths = {!! json_encode($monthlyConsumptions->pluck('month')) !!};
    const consumptionTotals = {!! json_encode($monthlyConsumptions->pluck('total')) !!};

    const consumptionChart = new Chart(document.getElementById('monthlyConsumptionChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: consumptionMonths.length > 0 ? consumptionMonths : ['No Data'],
            datasets: [{
                label: 'Units Consumed',
                data: consumptionTotals.length > 0 ? consumptionTotals : [0],
                borderColor: '#06b6d4', 
                backgroundColor: 'rgba(6, 182, 212, 0.05)',
                borderWidth: 2,
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#06b6d4'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: colors.gridColor }, ticks: { color: colors.labelColor } },
                y: { grid: { color: colors.gridColor }, ticks: { color: colors.labelColor } }
            }
        }
    });

    // --- Chart 3: Top 10 Fast Moving Items ---
    const fastMovingNames = {!! json_encode($fastMovingItems->pluck('name')) !!};
    const fastMovingTotals = {!! json_encode($fastMovingItems->pluck('total')) !!};

    const fastChart = new Chart(document.getElementById('fastMovingChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: fastMovingNames.length > 0 ? fastMovingNames : ['No Data'],
            datasets: [{
                label: 'Consumed Qty',
                data: fastMovingTotals.length > 0 ? fastMovingTotals : [0],
                backgroundColor: '#f59e0b', 
                borderWidth: 0,
                borderRadius: 6
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: colors.gridColor }, ticks: { color: colors.labelColor } },
                y: { grid: { display: false }, ticks: { color: colors.labelColor } }
            }
        }
    });

    // --- Chart 4: Top Vendors ---
    const vendorNames = {!! json_encode($topVendors->pluck('name')) !!};
    const vendorTotals = {!! json_encode($topVendors->pluck('total')) !!};

    const vendorsChart = new Chart(document.getElementById('topVendorsChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: vendorNames.length > 0 ? vendorNames : ['No Data'],
            datasets: [{
                data: vendorTotals.length > 0 ? vendorTotals : [1],
                backgroundColor: [
                    '#2563eb', 
                    '#06b6d4', 
                    '#f59e0b', 
                    '#10b981', 
                    '#ef4444'  
                ],
                borderWidth: 2,
                borderColor: 'var(--erp-bg-card)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'right',
                    labels: { color: colors.labelColor, font: { size: 9.5 } }
                }
            },
            cutout: '72%'
        }
    });

    // Handle Theme Changed Event to Redraw Charts
    window.addEventListener('themeChanged', function() {
        const themeColors = getThemeColors();
        
        [purchaseChart, consumptionChart, fastChart, vendorsChart].forEach(chart => {
            if (chart && chart.options && chart.options.scales) {
                if (chart.options.scales.x) {
                    chart.options.scales.x.grid.color = themeColors.gridColor;
                    chart.options.scales.x.ticks.color = themeColors.labelColor;
                }
                if (chart.options.scales.y) {
                    chart.options.scales.y.grid.color = themeColors.gridColor;
                    chart.options.scales.y.ticks.color = themeColors.labelColor;
                }
            }
            if (chart && chart.options && chart.options.plugins && chart.options.plugins.legend) {
                chart.options.plugins.legend.labels.color = themeColors.labelColor;
            }
            // Update doughnut border color
            if (chart === vendorsChart) {
                chart.data.datasets[0].borderColor = getComputedStyle(document.documentElement).getPropertyValue('--erp-bg-card').trim();
            }
            chart.update();
        });
    });

    // Tab buttons toggle styling
    const tabsList = document.querySelectorAll('#dashboardTabs button');
    tabsList.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            tabsList.forEach(b => {
                b.classList.remove('active', 'text-white');
                b.classList.add('text-secondary');
            });
            this.classList.add('active', 'text-white');
            this.classList.remove('text-secondary');
        });
    });
});
</script>
@endsection
