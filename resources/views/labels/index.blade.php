@extends('layouts.app')
@section('title', 'Label Designs')
@section('page-title', 'Label Design Management')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div><h5 class="mb-0 fw-bold">Label Designs</h5><small class="text-muted">Manage customer label designs</small></div>
    <a href="{{ route('label-designs.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Upload Design</a>
</div>

<div class="table-card p-3 mb-3">
    <form action="{{ route('label-designs.index') }}" method="GET" class="row g-2">
        <div class="col-md-4">
            <select name="customer_id" class="form-select form-select-sm">
                <option value="">All Customers</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ request('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->company_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="{{ route('label-designs.index') }}" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Customer</th><th>Design Name</th><th>Version</th><th>File Type</th><th>Current</th><th>Uploaded</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($designs as $design)
                <tr>
                    <td class="fw-semibold">{{ $design->customer->company_name }}</td>
                    <td>{{ $design->design_name }}</td>
                    <td><span class="badge bg-info text-dark">{{ $design->design_version }}</span></td>
                    <td><span class="badge bg-secondary">{{ strtoupper($design->file_type) }}</span></td>
                    <td>
                        @if($design->is_current)
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Current</span>
                        @else
                            <span class="text-muted small">–</span>
                        @endif
                    </td>
                    <td>{{ $design->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('label-designs.show', $design) }}" class="btn btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('label-designs.edit', $design) }}" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('label-designs.destroy', $design) }}" method="POST" onsubmit="return confirm('Delete this design?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No label designs found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($designs->hasPages())
    <div class="p-3 border-top">{{ $designs->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
