@extends('layouts.app')
@section('title', 'Add Customer')
@section('page-title', 'Add Customer')

@section('content')
<div class="page-header">
    <h5 class="mb-0 fw-bold">Add New Customer</h5>
</div>
<div class="table-card p-4">
    <form action="{{ route('customers.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Customer Code</label>
                <input type="text" class="form-control" value="{{ $code }}" readonly>
                <small class="text-muted">Auto-generated</small>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror"
                       value="{{ old('company_name') }}" required>
                @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Contact Person <span class="text-danger">*</span></label>
                <input type="text" name="contact_person" class="form-control @error('contact_person') is-invalid @enderror"
                       value="{{ old('contact_person') }}" required>
                @error('contact_person')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                       value="{{ old('mobile') }}" required>
                @error('mobile')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">GST Number</label>
                <input type="text" name="gst_number" class="form-control" value="{{ old('gst_number') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Customer Type <span class="text-danger">*</span></label>
                <select name="customer_type" class="form-select @error('customer_type') is-invalid @enderror" required>
                    <option value="">Select Type</option>
                    @foreach(['hotel'=>'Hotel','restaurant'=>'Restaurant','hospital'=>'Hospital','school'=>'School','corporate_office'=>'Corporate Office','event_organizer'=>'Event Organizer','distributor'=>'Distributor','other'=>'Other'] as $val => $label)
                        <option value="{{ $val }}" {{ old('customer_type') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('customer_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="active" {{ old('status','active') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3" required>{{ old('address') }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Save Customer</button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
