@extends('layouts.app')
@section('title', 'Add Payment')
@section('page-title', 'Add Payment')

@section('content')
<div class="page-header"><h5 class="mb-0 fw-bold">Record New Payment</h5></div>
<div class="row justify-content-center">
<div class="col-md-7">
<div class="table-card p-4">
    <form action="{{ route('payments.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Customer <span class="text-danger">*</span></label>
            <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                <option value="">Select Customer</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->company_name }}</option>
                @endforeach
            </select>
            @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Order <span class="text-danger">*</span></label>
            <select name="order_id" id="order_id" class="form-select @error('order_id') is-invalid @enderror" required>
                <option value="">Select Customer first</option>
                @if($selectedOrder)
                    <option value="{{ $selectedOrder->id }}" selected>{{ $selectedOrder->order_number }} – ₹{{ number_format($selectedOrder->outstanding_amount, 2) }} outstanding</option>
                @endif
            </select>
            @error('order_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div id="outstandingInfo" class="alert alert-info py-2 mb-3" style="display:none">
            <small><strong>Outstanding Amount:</strong> <span id="outstandingAmt"></span></small>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Payment Date <span class="text-danger">*</span></label>
                <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', date('Y-m-d')) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Amount (₹) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror"
                       value="{{ old('amount') }}" required min="0.01" placeholder="0.00">
                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Payment Mode <span class="text-danger">*</span></label>
                <select name="payment_mode" class="form-select" required>
                    @foreach(['cash'=>'Cash','upi'=>'UPI','bank_transfer'=>'Bank Transfer','cheque'=>'Cheque'] as $val => $label)
                        <option value="{{ $val }}" {{ old('payment_mode') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Remarks</label>
                <input type="text" name="remarks" class="form-control" value="{{ old('remarks') }}" placeholder="Optional notes">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Save Payment</button>
            <a href="{{ route('payments.index') }}" class="btn btn-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>
</div>
</div>
@endsection

@push('scripts')
<script>
// Load orders by customer (AJAX-like using embedded data)
const allOrders = @json(json_decode($allOrdersJson, true));

document.getElementById('customer_id').addEventListener('change', function() {
    const customerId = this.value;
    const orderSel   = document.getElementById('order_id');
    const info       = document.getElementById('outstandingInfo');

    orderSel.innerHTML = '<option value="">Select Order</option>';
    info.style.display = 'none';

    const customerOrders = allOrders.filter(o => o.customer_id == customerId);
    customerOrders.forEach(o => {
        const outstanding = parseFloat(o.outstanding).toFixed(2);
        const opt = document.createElement('option');
        opt.value = o.id;
        opt.textContent = o.order_number + ' – ₹' + outstanding + ' outstanding';
        opt.dataset.outstanding = outstanding;
        orderSel.appendChild(opt);
    });
});

document.getElementById('order_id').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const info = document.getElementById('outstandingInfo');
    if (opt.dataset.outstanding) {
        document.getElementById('outstandingAmt').textContent = '₹' + opt.dataset.outstanding;
        info.style.display = 'block';
    } else {
        info.style.display = 'none';
    }
});
</script>
@endpush
