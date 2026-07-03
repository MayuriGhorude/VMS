@extends('admin.layouts.app')

@section('title', 'Car Sub Models Directory')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6 mb-3 mb-md-0">
        <h4 class="mb-1 text-white fw-bold">Car Sub Models Master</h4>
        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage sub models, fuel types, variants and transmission configurations.</p>
    </div>
    <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2">
        <a href="{{ route('admin.master.car-sub-models.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 shadow-sm" style="background: var(--primary-gradient); border: none;">
            <i class="bi bi-plus-circle-fill"></i> Add Sub Model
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

<!-- Search & Filters -->
<div class="glass-card p-4 mb-4">
    <form action="{{ route('admin.master.car-sub-models.index') }}" method="GET" class="row g-3">
        <div class="col-md-5">
            <input type="text" class="form-control bg-dark text-white border-secondary shadow-none-focus placeholder-muted" id="search" name="search" value="{{ request('search') }}" placeholder="Search sub model, fuel, transmission...">
        </div>
        <div class="col-md-3">
            <select class="form-select bg-dark text-white border-secondary shadow-none-focus" id="car_model_id" name="car_model_id">
                <option value="">All Models</option>
                @foreach($models as $model)
                    <option value="{{ $model->id }}" {{ request('car_model_id') == $model->id ? 'selected' : '' }}>
                        {{ $model->company->company_name ?? 'N/A' }} - {{ $model->model_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 w-100" style="background: var(--primary-gradient); border: none;">Apply Filter</button>
            <a href="{{ route('admin.master.car-sub-models.index') }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-pill px-3 w-100 d-flex align-items-center justify-content-center">Clear</a>
        </div>
    </form>
</div>

<!-- Table list -->
<div class="glass-card p-4">
    <div class="table-responsive">
        <table class="table table-dark table-hover align-middle mb-0">
            <thead>
                <tr class="border-secondary text-white-50" style="font-size: 0.85rem;">
                    <th class="py-3 ps-2">ID</th>
                    <th class="py-3">Model Parent</th>
                    <th class="py-3">Sub Model Name</th>
                    <th class="py-3">Fuel & Trans</th>
                    <th class="py-3">Variant</th>
                    <th class="py-3">Status</th>
                    <th class="py-3 text-end pe-2">Actions</th>
                </tr>
            </thead>
            <tbody class="border-secondary" style="font-size: 0.875rem;">
                @forelse($subModels as $sub)
                    <tr class="border-bottom border-secondary border-opacity-50">
                        <td class="py-3 ps-2 text-white-50">{{ $sub->id }}</td>
                        <td class="py-3">
                            <span class="d-block text-white fw-medium">{{ $sub->model->model_name ?? 'N/A' }}</span>
                            <small class="text-muted">{{ $sub->model->company->company_name ?? 'N/A' }}</small>
                        </td>
                        <td class="py-3 text-white fw-bold">{{ $sub->sub_model_name }}</td>
                        <td class="py-3">
                            <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2 py-1 fs-7">{{ $sub->fuel_type }}</span>
                            <span class="badge bg-secondary bg-opacity-25 text-white-50 border border-secondary rounded-pill px-2 py-1 fs-7">{{ $sub->transmission }}</span>
                        </td>
                        <td class="py-3 text-white-50">{{ $sub->variant ?: 'N/A' }}</td>
                        <td class="py-3">
                            <form action="{{ route('admin.master.car-sub-models.toggle', $sub) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="border-0 bg-transparent p-0">
                                    <span class="badge {{ $sub->status === 'Active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 border {{ $sub->status === 'Active' ? 'border-success' : 'border-danger' }} border-opacity-25 rounded-pill px-2.5 py-1.5 fs-7 cursor-pointer">
                                        {{ $sub->status }} <i class="bi bi-arrow-left-right ms-1" style="font-size: 0.65rem;"></i>
                                    </span>
                                </button>
                            </form>
                        </td>
                        <td class="text-end pe-2">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.master.car-sub-models.show', $sub) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5"><i class="bi bi-eye-fill"></i></a>
                                <a href="{{ route('admin.master.car-sub-models.edit', $sub) }}" class="btn btn-outline-secondary border-secondary text-white-50 hover-bg-secondary btn-sm rounded-circle p-1.5"><i class="bi bi-pencil-fill"></i></a>
                                <form action="{{ route('admin.master.car-sub-models.destroy', $sub) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to soft delete this sub model?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger border-danger border-opacity-25 text-danger hover-bg-danger btn-sm rounded-circle p-1.5"><i class="bi bi-trash3-fill"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-white-50">
                            <i class="bi bi-car-front fs-2 d-block mb-3 text-secondary"></i>
                            No sub models found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($subModels->hasPages())
        <div class="mt-4 border-top border-secondary border-opacity-30 pt-3 d-flex justify-content-center">
            {{ $subModels->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
