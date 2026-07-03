@extends('layouts.app')
@section('title', 'Edit Customer')
@section('page-title', 'Edit Customer')

@section('content')
<div class="page-header">
    <h5 class="mb-0 fw-bold">Edit Customer – {{ $customer->customer_code }}</h5>
</div>
<div class="table-card p-4">
    <form action="{{ route('customers.update', $customer) }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Customer Code</label>
                <input type="text" class="form-control" value="{{ $customer->customer_code }}" readonly>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror"
                       value="{{ old('company_name', $customer->company_name) }}" required>
                @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Contact Person <span class="text-danger">*</span></label>
                <input type="text" name="contact_person" class="form-control"
                       value="{{ old('contact_person', $customer->contact_person) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                <input type="text" name="mobile" class="form-control"
                       value="{{ old('mobile', $customer->mobile) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">GST Number</label>
                <input type="text" name="gst_number" class="form-control" value="{{ old('gst_number', $customer->gst_number) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Customer Type <span class="text-danger">*</span></label>
                <select name="customer_type" class="form-select" required>
                    @foreach(['hotel'=>'Hotel','restaurant'=>'Restaurant','hospital'=>'Hospital','school'=>'School','corporate_office'=>'Corporate Office','event_organizer'=>'Event Organizer','distributor'=>'Distributor','other'=>'Other'] as $val => $label)
                        <option value="{{ $val }}" {{ old('customer_type', $customer->customer_type) == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                    <option value="active" {{ old('status', $customer->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $customer->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control" rows="3" required>{{ old('address', $customer->address) }}</textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle me-1"></i>Update Customer</button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
