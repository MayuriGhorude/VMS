@extends('admin.layouts.app')

@section('title', 'Consumption History: ' . $item->item_name)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Material Consumption History</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">List of spare parts issued and consumed by workshop repair orders for: <strong class="text-white">{{ $item->item_name }} ({{ $item->item_code }})</strong>.</p>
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
                    <th class="py-3 ps-2">Issue / Consumption No</th>
                    <th class="py-3">Job Card No</th>
                    <th class="py-3">Customer</th>
                    <th class="py-3 text-end">Issued Qty</th>
                    <th class="py-3 text-center">Issue Date</th>
                </tr>
            </thead>
            <tbody class="border-secondary text-white-50" style="font-size: 0.875rem;">
                @forelse($consumptions as $row)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <td class="py-3 ps-2 fw-bold text-white fw-mono">
                            {{ $row->consumption->consumption_no }}
                        </td>
                        <td class="fw-mono">
                            <a href="{{ route('admin.job-cards.show', $row->consumption->job_card_id) }}" class="text-info text-decoration-none fw-semibold">
                                {{ $row->consumption->jobCard->job_card_no }}
                            </a>
                        </td>
                        <td>{{ $row->consumption->jobCard->customer->customer_name }}</td>
                        <td class="text-end fw-bold fw-mono text-warning">{{ number_format($row->quantity, 2) }} {{ $item->unit }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($row->consumption->consumption_date)->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-white-50">No consumption records registered for this item.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($consumptions->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $consumptions->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
