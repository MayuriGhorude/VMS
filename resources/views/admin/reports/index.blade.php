@extends('admin.layouts.app')

@section('title', 'Procurement & Stock Reports')

@section('content')
<!-- Page Header -->
<div class="row mb-4 align-items-center d-print-none">
    <div class="col-md-7 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Procurement & Inventory Reports</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Generate audited summaries for warehouse stock levels, vendor spends, purchase frequencies, and date wise ledger metrics.</p>
    </div>
    <div class="col-md-5 d-flex justify-content-md-end gap-2">
        <button onclick="exportTableToCSV('report-export.csv')" class="btn btn-sm btn-outline-success rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </button>
        <button onclick="window.print()" class="btn btn-sm btn-outline-info rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-printer"></i> Print / PDF
        </button>
    </div>
</div>

<!-- Tabs Navigation -->
<div class="row mb-4 d-print-none">
    <div class="col-12">
        <ul class="nav nav-pills gap-2 bg-dark bg-opacity-40 p-2 rounded-3 border border-secondary border-opacity-25">
            <li class="nav-item">
                <a class="nav-link rounded-pill px-3.5 {{ $tab === 'inward' ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}" href="{{ route('admin.reports.index', ['tab' => 'inward']) }}">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Inward Report
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-3.5 {{ $tab === 'stock' ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}" href="{{ route('admin.reports.index', ['tab' => 'stock']) }}">
                    <i class="bi bi-box-seam me-2"></i> Stock Ledger
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-3.5 {{ $tab === 'vendor' ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}" href="{{ route('admin.reports.index', ['tab' => 'vendor']) }}">
                    <i class="bi bi-building me-2"></i> Vendor Purchases
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-3.5 {{ $tab === 'item' ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}" href="{{ route('admin.reports.index', ['tab' => 'item']) }}">
                    <i class="bi bi-tags me-2"></i> Item Purchases
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-3.5 {{ $tab === 'date_wise' ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}" href="{{ route('admin.reports.index', ['tab' => 'date_wise']) }}">
                    <i class="bi bi-calendar3 me-2"></i> Date Wise purchases
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Filters Panel -->
<div class="glass-card p-4 mb-4 d-print-none">
    <h6 class="text-white mb-3 fw-bold"><i class="bi bi-funnel-fill text-primary me-2"></i> Report Filter Metrics</h6>
    <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-3">
        <input type="hidden" name="tab" value="{{ $tab }}">

        <!-- Date From -->
        <div class="col-md-3">
            <label for="date_from" class="form-label text-white-50 fs-7.5 fw-medium">Date From</label>
            <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus" id="date_from" name="date_from" value="{{ request('date_from') }}">
        </div>

        <!-- Date To -->
        <div class="col-md-3">
            <label for="date_to" class="form-label text-white-50 fs-7.5 fw-medium">Date To</label>
            <input type="date" class="form-control bg-dark text-white border-secondary shadow-none-focus" id="date_to" name="date_to" value="{{ request('date_to') }}">
        </div>

        @if(in_array($tab, ['inward', 'vendor']))
        <!-- Vendor -->
        <div class="col-md-3">
            <label for="vendor_id" class="form-label text-white-50 fs-7.5 fw-medium">Vendor</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="vendor_id" name="vendor_id">
                <option value="">All Vendors</option>
                @foreach($vendors as $v)
                    <option value="{{ $v->id }}" {{ request('vendor_id') == $v->id ? 'selected' : '' }}>{{ $v->company_name }}</option>
                @endforeach
            </select>
        </div>
        @endif

        @if(in_array($tab, ['stock', 'item']))
        <!-- Item -->
        <div class="col-md-3">
            <label for="item_id" class="form-label text-white-50 fs-7.5 fw-medium">Item</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="item_id" name="item_id">
                <option value="">All Items</option>
                @foreach($itemsList as $it)
                    <option value="{{ $it->id }}" {{ request('item_id') == $it->id ? 'selected' : '' }}>{{ $it->item_name }} ({{ $it->item_code }})</option>
                @endforeach
            </select>
        </div>
        @endif

        @if(in_array($tab, ['inward', 'date_wise']))
        <!-- Purpose -->
        <div class="col-md-2">
            <label for="inward_purpose" class="form-label text-white-50 fs-7.5 fw-medium">Inward Purpose</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="inward_purpose" name="inward_purpose">
                <option value="">All Purposes</option>
                <option value="Stock" {{ request('inward_purpose') === 'Stock' ? 'selected' : '' }}>Stock</option>
                <option value="Specific" {{ request('inward_purpose') === 'Specific' ? 'selected' : '' }}>Specific</option>
            </select>
        </div>
        @endif

        <!-- General Search -->
        <div class="col-md-3">
            <label for="search" class="form-label text-white-50 fs-7.5 fw-medium">General Search</label>
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search details...">
        </div>

        <!-- Sorting -->
        <div class="col-md-2">
            <label for="sort" class="form-label text-white-50 fs-7.5 fw-medium">Sort Order</label>
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="sort" name="sort">
                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest Logged</option>
                <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest Logged</option>
                @if($tab === 'inward')
                    <option value="vendor" {{ request('sort') === 'vendor' ? 'selected' : '' }}>Vendor Name</option>
                @endif
                @if($tab === 'stock')
                    <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Item Name</option>
                @endif
                @if($tab === 'vendor')
                    <option value="spent" {{ request('sort') === 'spent' ? 'selected' : '' }}>Total Spent</option>
                @endif
                @if($tab === 'item')
                    <option value="qty" {{ request('sort') === 'qty' ? 'selected' : '' }}>Total Quantity</option>
                    <option value="value" {{ request('sort') === 'value' ? 'selected' : '' }}>Total Value</option>
                @endif
            </select>
        </div>

        <!-- Actions -->
        <div class="col-12 d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('admin.reports.index', ['tab' => $tab]) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
                Clear Filters
            </a>
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
                <i class="bi bi-filter"></i> Compile Report
            </button>
        </div>
    </form>
</div>

<!-- Report Content Card -->
<div class="glass-card p-4">
    <!-- Printable Header (Visible only when printing) -->
    <div class="d-none d-print-block border-bottom border-secondary pb-3 mb-4 text-center">
        <h3 class="text-white fw-bold">VEHICLE MANAGEMENT SYSTEM (VMS)</h3>
        <h5 class="text-white-50 text-uppercase">{{ str_replace('_', ' ', $tab) }} SUMMARY REPORT</h5>
        <small class="text-muted">Compiled on {{ date('M d, Y h:i A') }}</small>
    </div>

    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0" id="reportTable">
            @if($tab === 'inward')
                <!-- INWARD REPORT -->
                <thead>
                    <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                        <th>Inward No</th>
                        <th>Vendor / Supplier</th>
                        <th>Purpose</th>
                        <th>Bill Reference</th>
                        <th>Inward Date</th>
                        <th class="text-end">Total Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="border-secondary" style="font-size: 0.875rem;">
                    @forelse($reportData as $row)
                        <tr class="border-bottom border-secondary border-opacity-50">
                            <td class="fw-bold text-white fw-mono">{{ $row->inward_no }}</td>
                            <td>{{ $row->vendor->company_name }}</td>
                            <td>
                                @if($row->inward_purpose === 'Specific')
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-2 py-0.5" style="font-size: 0.75rem;">Specific ({{ $row->vehicle->registration_no ?? 'N/A' }})</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2 py-0.5" style="font-size: 0.75rem;">Stock</span>
                                @endif
                            </td>
                            <td>No: <span class="text-white-50 fw-mono">{{ $row->bill_no }}</span> ({{ \Carbon\Carbon::parse($row->bill_date)->format('M d, Y') }})</td>
                            <td>{{ \Carbon\Carbon::parse($row->inward_date)->format('M d, Y') }}</td>
                            <td class="text-end fw-bold text-warning fw-mono">{{ number_format($row->total_amount, 2) }}</td>
                            <td>
                                <span class="badge {{ $row->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $row->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-2.5 py-1" style="font-size: 0.75rem;">
                                    {{ $row->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5 text-white-50">No inward records found.</td></tr>
                    @endforelse
                </tbody>

            @elseif($tab === 'stock')
                <!-- STOCK LEDGER / INVENTORY LEVELS -->
                <thead>
                    <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Brand</th>
                        <th>Type</th>
                        <th class="text-end">Current Stock</th>
                        <th class="text-end">Minimum Stock</th>
                        <th>Unit</th>
                        <th class="text-center">Stock Warning</th>
                    </tr>
                </thead>
                <tbody class="border-secondary" style="font-size: 0.875rem;">
                    @forelse($reportData as $row)
                        <tr class="border-bottom border-secondary border-opacity-50">
                            <td class="fw-bold text-white fw-mono">{{ $row->item_code }}</td>
                            <td>{{ $row->item_name }}</td>
                            <td>{{ $row->brand }}</td>
                            <td>{{ $row->type }}</td>
                            <td class="text-end fw-semibold {{ $row->hasLowStock() ? 'text-danger' : 'text-success' }}">{{ $row->current_stock }}</td>
                            <td class="text-end text-white-50">{{ $row->minimum_stock }}</td>
                            <td>{{ $row->unit }}</td>
                            <td class="text-center">
                                @if($row->hasLowStock())
                                    <span class="badge bg-danger text-danger bg-opacity-10 border border-danger border-opacity-25 rounded-pill px-2.5 py-1" style="font-size: 0.75rem;"><i class="bi bi-shield-fill-exclamation me-1 animate-pulse"></i> Low Stock</span>
                                @else
                                    <span class="badge bg-success text-success bg-opacity-10 border border-success border-opacity-25 rounded-pill px-2.5 py-1" style="font-size: 0.75rem;"><i class="bi bi-check-circle-fill me-1"></i> Normal</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-5 text-white-50">No inventory items found.</td></tr>
                    @endforelse
                </tbody>

            @elseif($tab === 'vendor')
                <!-- VENDOR PURCHASES SUMMARY -->
                <thead>
                    <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                        <th>Vendor / Supplier</th>
                        <th>Vendor For</th>
                        <th>Contact No</th>
                        <th class="text-center">Invoices Count</th>
                        <th>Last Inward Date</th>
                        <th class="text-end">Cumulative Value</th>
                    </tr>
                </thead>
                <tbody class="border-secondary" style="font-size: 0.875rem;">
                    @forelse($reportData as $row)
                        <tr class="border-bottom border-secondary border-opacity-50">
                            <td class="fw-semibold text-white">{{ $row->company_name }}</td>
                            <td>{{ $row->vendor_for }}</td>
                            <td>{{ $row->contact_no }}</td>
                            <td class="text-center fw-semibold text-white-50">{{ $row->total_invoices }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->last_purchase_date)->format('M d, Y') }}</td>
                            <td class="text-end fw-bold text-warning fw-mono">{{ number_format($row->total_spent, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-white-50">No vendor purchase entries found.</td></tr>
                    @endforelse
                </tbody>

            @elseif($tab === 'item')
                <!-- ITEM PURCHASES SUMMARY -->
                <thead>
                    <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                        <th>Item Code</th>
                        <th>Item Name</th>
                        <th>Brand</th>
                        <th>Type</th>
                        <th class="text-center">Total Quantity purchased</th>
                        <th class="text-end">Average Rate</th>
                        <th>Last Inward Date</th>
                        <th class="text-end">Total Procurement Cost</th>
                    </tr>
                </thead>
                <tbody class="border-secondary" style="font-size: 0.875rem;">
                    @forelse($reportData as $row)
                        <tr class="border-bottom border-secondary border-opacity-50">
                            <td class="fw-bold text-white fw-mono">{{ $row->item_code }}</td>
                            <td class="fw-semibold text-white">{{ $row->item_name }}</td>
                            <td>{{ $row->brand }}</td>
                            <td>{{ $row->type }}</td>
                            <td class="text-center fw-bold text-white-50">{{ $row->total_qty }}</td>
                            <td class="text-end fw-mono">{{ number_format($row->avg_rate, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->last_inward_date)->format('M d, Y') }}</td>
                            <td class="text-end fw-bold text-warning fw-mono">{{ number_format($row->total_value, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-5 text-white-50">No item purchase entries found.</td></tr>
                    @endforelse
                </tbody>

            @elseif($tab === 'date_wise')
                <!-- DATE WISE PROCUREMENT SUMMARY -->
                <thead>
                    <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                        <th>Inward Receipt Date</th>
                        <th class="text-center">Inwards Logged</th>
                        <th class="text-end">Procured Amount (INR)</th>
                    </tr>
                </thead>
                <tbody class="border-secondary" style="font-size: 0.875rem;">
                    @forelse($reportData as $row)
                        <tr class="border-bottom border-secondary border-opacity-50">
                            <td class="fw-semibold text-white">{{ \Carbon\Carbon::parse($row->inward_date)->format('M d, Y') }}</td>
                            <td class="text-center text-white-50">{{ $row->total_invoices }}</td>
                            <td class="text-end fw-bold text-warning fw-mono">{{ number_format($row->total_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center py-5 text-white-50">No date wise purchase entries found.</td></tr>
                    @endforelse
                </tbody>
            @endif
        </table>
    </div>

    <!-- Pagination links -->
    @if ($reportData->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center d-print-none">
            {{ $reportData->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<!-- Ledger Postings History Sub-Panel (Visible only in Stock Report) -->
@if($tab === 'stock' && isset($recentLedgers) && count($recentLedgers) > 0)
<div class="glass-card p-4 mt-4">
    <h6 class="text-warning fw-bold mb-3 border-bottom border-secondary border-opacity-30 pb-2"><i class="bi bi-clock-history me-2"></i> Recent Stock Ledger Postings (IN / OUT Logs)</h6>
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0" style="font-size: 0.85rem;">
            <thead>
                <tr class="border-secondary text-white-50">
                    <th class="py-2.5">Posting Time</th>
                    <th>Item</th>
                    <th>Transaction</th>
                    <th class="text-center">Qty Logged</th>
                    <th class="text-end">Previous Stock</th>
                    <th class="text-end">Current Stock</th>
                    <th>Log Reference</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody class="border-secondary text-white-50">
                @foreach($recentLedgers as $led)
                    <tr class="border-bottom border-secondary border-opacity-30">
                        <td class="py-2.5">{{ $led->created_at->format('M d, Y h:i A') }}</td>
                        <td class="fw-semibold text-white">{{ $led->item->item_name }} ({{ $led->item->item_code }})</td>
                        <td>
                            @if($led->transaction_type === 'IN')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2.5 py-0.5">IN (Purchased)</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2.5 py-0.5">OUT (Disbursed)</span>
                            @endif
                        </td>
                        <td class="text-center fw-bold text-white">{{ $led->quantity }}</td>
                        <td class="text-end fw-mono">{{ $led->previous_stock }}</td>
                        <td class="text-end fw-mono text-white fw-bold">{{ $led->current_stock }}</td>
                        <td>{{ $led->remarks }}</td>
                        <td>{{ $led->creator->name ?? 'System' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Client-side CSV/Excel Table Exporter JS -->
<script>
    function exportTableToCSV(filename) {
        let csv = [];
        let rows = document.querySelectorAll("#reportTable tr");
        
        for (let i = 0; i < rows.length; i++) {
            let row = [], cols = rows[i].querySelectorAll("td, th");
            
            for (let j = 0; j < cols.length; j++) {
                // Clean content to escape comma conflicts
                let cleanText = cols[j].innerText.trim().replace(/"/g, '""');
                row.push('"' + cleanText + '"');
            }
            csv.push(row.join(","));
        }

        // Download CSV file
        let csvFile = new Blob([csv.join("\n")], { type: "text/csv;charset=utf-8;" });
        let downloadLink = document.createElement("a");
        downloadLink.download = filename;
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = "none";
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }
</script>

<!-- CSS Print Media Stylesheet -->
<style>
@media print {
    body {
        background-color: #ffffff !important;
        color: #000000 !important;
    }
    .glass-card {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
    }
    .table {
        color: #000000 !important;
        border-color: #333333 !important;
    }
    .table td, .table th {
        color: #000000 !important;
    }
    .badge {
        color: #000000 !important;
        border: 1px solid #333333 !important;
        background: transparent !important;
    }
    .nav, .btn, .d-print-none, form {
        display: none !important;
    }
}
</style>
@endsection
