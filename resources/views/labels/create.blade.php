@extends('layouts.app')
@section('title', 'Upload Label Design')
@section('page-title', 'Upload Label Design')

@section('content')
<div class="page-header"><h5 class="mb-0 fw-bold">Upload New Label Design</h5></div>
<div class="row justify-content-center">
<div class="col-md-7">
<div class="table-card p-4">
    <form action="{{ route('label-designs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Customer <span class="text-danger">*</span></label>
            <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                <option value="">Select Customer</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->company_name }} ({{ $c->customer_code }})</option>
                @endforeach
            </select>
            @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label fw-semibold">Design Name <span class="text-danger">*</span></label>
                <input type="text" name="design_name" class="form-control @error('design_name') is-invalid @enderror"
                       value="{{ old('design_name') }}" placeholder="e.g. ABC Hotel Label" required>
                @error('design_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Version <span class="text-danger">*</span></label>
                <input type="text" name="design_version" class="form-control @error('design_version') is-invalid @enderror"
                       value="{{ old('design_version') }}" placeholder="e.g. v1.0" required>
                @error('design_version')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mt-3 mb-3">
            <label class="form-label fw-semibold">Upload File <span class="text-danger">*</span></label>
            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf" required>
            <small class="text-muted">Supported: JPG, PNG, PDF — Max 5MB</small>
            @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Remarks</label>
            <textarea name="remarks" class="form-control" rows="2" placeholder="Any notes about this design...">{{ old('remarks') }}</textarea>
        </div>
        <div class="mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_current" id="is_current" value="1"
                       {{ old('is_current') ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="is_current">
                    Mark as Current Approved Design
                </label>
            </div>
        </div>
        <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i>Upload Design</button>
        <a href="{{ route('label-designs.index') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
</div>
</div>
@endsection
