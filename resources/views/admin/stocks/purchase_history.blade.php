@extends('admin.layouts.app')

@section('title', 'Purchase History: ' . $item->item_name)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Procurement / Purchase History</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Inward entries logged for item: <strong class="text-white">{{ $item->item_name }} ({{ $item->item_code }})</strong>.</p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.stocks.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Stock Status
        </a>
    </div>
</div>

<div class="glass-card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                    <th class="py-3 ps-2">Inward Receipt</th>
                    <th class="py-3">Vendor / Supplier</th>
                    <th class="py-3 text-end">Inward Qty</th>
                    <th class="py-3 text-end">Remaining Qty (Batch)</th>
                    <th class="py-3 text-end">Purchase Rate (INR)</th>
                    <th class="py-3 text-end">Purchase Value (INR)</th>
                    <th class="py-3 text-center">Receipt Date</th>
                </tr>
            </thead>
            <tbody class="border-secondary text-white-50" style="font-size: 0.875rem;">
                @forelse($history as $row)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <td class="py-3 ps-2 fw-bold text-white fw-mono">
                            {{ $row->inward->inward_no }}
                        </td>
                        <td>{{ $row->inward->vendor->company_name }}</td>
                        <td class="text-end fw-bold fw-mono">{{ number_format($row->quantity, 2) }} {{ $item->unit }}</td>
                        <td class="text-end fw-mono text-info">{{ number_format($row->remaining_qty, 2) }}</td>
                        <td class="text-end fw-mono">₹{{ number_format($row->purchase_rate, 2) }}</td>
                        <td class="text-end fw-mono">₹{{ number_format($row->purchase_value, 2) }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($row->inward->inward_date)->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-white-50">No purchase records registered for this item.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($history->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $history->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
