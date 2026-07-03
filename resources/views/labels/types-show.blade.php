@extends('layouts.app')
@section('title', 'Label Type Details')
@section('page-title', 'Label Type Details')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0 fw-bold">{{ $labelType->label_name }}</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('label-types.edit', $labelType) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('label-types.index') }}" class="btn btn-sm btn-secondary">Back</a>
    </div>
</div>

<div class="row justify-content-center">
<div class="col-md-6">
<div class="table-card p-4">
    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-tags me-2"></i>Label Type Information</h6>
    <table class="table table-borderless table-sm mb-0">
        <tr><th width="40%">Label Name</th><td class="fw-semibold">{{ $labelType->label_name }}</td></tr>
        <tr><th>Description</th><td>{{ $labelType->description ?? '–' }}</td></tr>
        <tr><th>Created</th><td>{{ $labelType->created_at->format('d M Y') }}</td></tr>
    </table>
</div>
</div>
</div>
@endsection
