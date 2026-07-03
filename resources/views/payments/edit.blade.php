@extends('layouts.app')
@section('title', 'Edit Payment')
@section('page-title', 'Edit Payment')

@section('content')
<div class="page-header"><h5 class="mb-0 fw-bold">Edit Payment – {{ $payment->payment_number }}</h5></div>
<div class="row justify-content-center">
<div class="col-md-6">
<div class="table-card p-4">
    <form action="{{ route('payments.update', $payment) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Customer</label>
            <input type="text" class="form-control" value="{{ $payment->customer->company_name }}" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Order</label>
            <input type="text" class="form-control" value="{{ $payment->order->order_number }}" readonly>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Payment Date <span class="text-danger">*</span></label>
                <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', $payment->payment_date->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Amount (₹) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount', $payment->amount) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Payment Mode</label>
                <select name="payment_mode" class="form-select">
                    @foreach(['cash'=>'Cash','upi'=>'UPI','bank_transfer'=>'Bank Transfer','cheque'=>'Cheque'] as $val => $label)
                        <option value="{{ $val }}" {{ old('payment_mode', $payment->payment_mode) == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Remarks</label>
                <input type="text" name="remarks" class="form-control" value="{{ old('remarks', $payment->remarks) }}">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle me-1"></i>Update Payment</button>
            <a href="{{ route('payments.index') }}" class="btn btn-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
</div>
</div>
@endsection
