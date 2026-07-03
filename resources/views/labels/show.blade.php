@extends('layouts.app')
@section('title', 'Label Design Details')
@section('page-title', 'Label Design Details')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0 fw-bold">{{ $labelDesign->design_name }}</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('label-designs.edit', $labelDesign) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('label-designs.index') }}" class="btn btn-sm btn-secondary">Back</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="table-card p-4">
            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle me-2"></i>Design Info</h6>
            <table class="table table-borderless table-sm mb-0">
                <tr><th width="45%">Customer</th><td>{{ $labelDesign->customer->company_name }}</td></tr>
                <tr><th>Design Name</th><td>{{ $labelDesign->design_name }}</td></tr>
                <tr><th>Version</th><td><span class="badge bg-info text-dark">{{ $labelDesign->design_version }}</span></td></tr>
                <tr><th>File Type</th><td><span class="badge bg-secondary">{{ strtoupper($labelDesign->file_type) }}</span></td></tr>
                <tr><th>Status</th>
                    <td>
                        @if($labelDesign->is_current)
                            <span class="badge bg-success">Current Approved</span>
                        @else
                            <span class="badge bg-secondary">Archived</span>
                        @endif
                    </td>
                </tr>
                <tr><th>Remarks</th><td>{{ $labelDesign->remarks ?? '–' }}</td></tr>
                <tr><th>Uploaded</th><td>{{ $labelDesign->created_at->format('d M Y') }}</td></tr>
            </table>
            <div class="mt-3">
                <a href="{{ Storage::url($labelDesign->file_path) }}" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-download me-1"></i>View / Download File
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="table-card p-4">
            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-clock-history me-2"></i>Design History – {{ $labelDesign->customer->company_name }}</h6>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Name</th><th>Version</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        @foreach($history as $h)
                        <tr class="{{ $h->id === $labelDesign->id ? 'table-primary' : '' }}">
                            <td>{{ $h->design_name }}</td>
                            <td>{{ $h->design_version }}</td>
                            <td>
                                @if($h->is_current)
                                    <span class="badge bg-success">Current</span>
                                @else
                                    <span class="badge bg-secondary">Archived</span>
                                @endif
                            </td>
                            <td>{{ $h->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
