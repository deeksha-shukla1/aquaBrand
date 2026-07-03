@extends('layouts.app')
@section('title', 'Add Label Type')
@section('page-title', 'Add Label Type')

@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<div class="table-card p-4">
    <h5 class="fw-bold mb-4">Add Label Type</h5>
    <form action="{{ route('label-types.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Label Name <span class="text-danger">*</span></label>
            <input type="text" name="label_name" class="form-control @error('label_name') is-invalid @enderror" value="{{ old('label_name') }}" required>
            @error('label_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('label-types.index') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
</div>
</div>
@endsection
