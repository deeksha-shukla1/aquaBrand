@extends('layouts.app')
@section('title', 'Edit Label Design')
@section('page-title', 'Edit Label Design')

@section('content')
<div class="page-header"><h5 class="mb-0 fw-bold">Edit Label Design</h5></div>
<div class="row justify-content-center">
<div class="col-md-7">
<div class="table-card p-4">
    <form action="{{ route('label-designs.update', $labelDesign) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Customer</label>
            <input type="text" class="form-control" value="{{ $labelDesign->customer->company_name }}" readonly>
        </div>
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Design Name <span class="text-danger">*</span></label>
                <input type="text" name="design_name" class="form-control" value="{{ old('design_name', $labelDesign->design_name) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Version <span class="text-danger">*</span></label>
                <input type="text" name="design_version" class="form-control" value="{{ old('design_version', $labelDesign->design_version) }}" required>
            </div>
        </div>
        <div class="mt-3 mb-3">
            <label class="form-label fw-semibold">Replace File <small class="text-muted">(leave blank to keep existing)</small></label>
            <input type="file" name="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
            <small class="text-muted">Current: {{ $labelDesign->file_type }} file | Supported: JPG, PNG, PDF — Max 5MB</small>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Remarks</label>
            <textarea name="remarks" class="form-control" rows="2">{{ old('remarks', $labelDesign->remarks) }}</textarea>
        </div>
        <div class="mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_current" id="is_current" value="1"
                       {{ old('is_current', $labelDesign->is_current) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="is_current">Mark as Current Approved Design</label>
            </div>
        </div>
        <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle me-1"></i>Update Design</button>
        <a href="{{ route('label-designs.index') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
</div>
</div>
@endsection
