@extends('layouts.app')
@section('title', 'Edit Label Type')
@section('page-title', 'Edit Label Type')

@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<div class="table-card p-4">
    <h5 class="fw-bold mb-4">Edit Label Type</h5>
    <form action="{{ route('label-types.update', $labelType) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Label Name <span class="text-danger">*</span></label>
            <input type="text" name="label_name" class="form-control" value="{{ old('label_name', $labelType->label_name) }}" required>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $labelType->description) }}</textarea>
        </div>
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('label-types.index') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
</div>
</div>
@endsection
