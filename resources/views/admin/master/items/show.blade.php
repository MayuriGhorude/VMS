@extends('admin.layouts.app')

@section('title', 'Item Details: ' . $item->item_name)

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h4 class="mb-1 text-white fw-bold">Item Master: Detailed View</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Showing comprehensive parameters for item: <strong class="text-white">{{ $item->item_name }}</strong></p>
    </div>
    <div class="col-md-4 d-flex justify-content-md-end mt-3 mt-md-0">
        <a href="{{ route('admin.master.items.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary border-opacity-50 pb-3 mb-4">
                <div>
                    <h5 class="text-white mb-1 fw-bold">{{ $item->item_name }}</h5>
                    <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2.5 py-1">{{ $item->item_code }}</span>
                </div>
                <div class="text-end">
                    <span class="d-block text-white-50 fs-7">Status</span>
                    <span class="badge {{ $item->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $item->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-3 py-1.5 fs-7 fw-semibold">
                        {{ $item->status }}
                    </span>
                </div>
            </div>

            <!-- Parameters Grid -->
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Item Type</small>
                        <span class="fw-semibold text-white d-flex align-items-center gap-2">
                            @if ($item->type === 'Material')
                                <i class="bi bi-box-seam text-info"></i> Material
                            @else
                                <i class="bi bi-gear-wide-connected text-warning"></i> Service
                            @endif
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Brand</small>
                        <span class="fw-semibold text-white d-flex align-items-center gap-2">
                            <i class="bi bi-tags text-primary"></i> {{ $item->brand }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Created By</small>
                        <span class="fw-semibold text-white d-flex align-items-center gap-2">
                            <i class="bi bi-person-fill text-secondary"></i> {{ $item->creator->name ?? 'System' }}
                        </span>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Created At</small>
                        <span class="fw-semibold text-white d-flex align-items-center gap-2">
                            <i class="bi bi-calendar3 text-secondary"></i> {{ $item->created_at->format('M d, Y h:i A') }}
                        </span>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="bg-secondary bg-opacity-20 rounded-3 p-3 border border-secondary border-opacity-20">
                        <small class="text-white-50 d-block fs-7 mb-1">Description</small>
                        <p class="text-white-50 mb-0" style="white-space: pre-line;">{{ $item->description ?: 'No description provided for this item.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="d-flex justify-content-end gap-2 border-top border-secondary border-opacity-50 pt-3 mt-4">
                <form action="{{ route('admin.master.items.toggle', $item) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 py-2">
                        Toggle Status
                    </button>
                </form>

                <a href="{{ route('admin.master.items.edit', $item) }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2" style="background: var(--primary-gradient); border: none;">
                    <i class="bi bi-pencil-square"></i> Edit Item
                </a>

                <form action="{{ route('admin.master.items.destroy', $item) }}" method="POST" onsubmit="return confirm('Are you sure you want to soft delete this item?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2">
                        <i class="bi bi-trash3-fill"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
