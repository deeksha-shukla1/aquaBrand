@extends('layouts.app')
@section('title', 'Edit Order')
@section('page-title', 'Edit Order')

@section('content')
<div class="page-header"><h5 class="mb-0 fw-bold">Edit Order – {{ $order->order_number }}</h5></div>
<div class="table-card p-4">
    <form action="{{ route('orders.update', $order) }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Customer</label>
                <input type="text" class="form-control" value="{{ $order->customer->company_name }}" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Product</label>
                <input type="text" class="form-control" value="{{ $order->product->product_name }} – ₹{{ $order->unit_price }}" readonly>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity', $order->quantity) }}" min="1" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Unit Price</label>
                <input type="text" class="form-control" value="₹{{ number_format($order->unit_price, 2) }}" readonly>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Total Amount</label>
                <input type="text" id="total_display" class="form-control fw-bold" value="₹{{ number_format($order->total_amount, 2) }}" readonly>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Delivery Date</label>
                <input type="date" name="delivery_date" class="form-control" value="{{ old('delivery_date', $order->delivery_date?->format('Y-m-d')) }}">
            </div>

            @if($order->product->isCustom())
            <div class="col-12">
                <hr><h6 class="fw-bold text-primary"><i class="bi bi-image me-2"></i>Custom Order Details</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Label Type</label>
                        <select name="label_type_id" class="form-select">
                            <option value="">Select Label Type</option>
                            @foreach($labelTypes as $lt)
                                <option value="{{ $lt->id }}" {{ old('label_type_id', $order->label_type_id) == $lt->id ? 'selected' : '' }}>{{ $lt->label_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Label Design</label>
                        <select name="label_design_id" class="form-select">
                            <option value="">Select Design Version</option>
                            @foreach($labelDesigns as $d)
                                <option value="{{ $d->id }}" {{ old('label_design_id', $order->label_design_id) == $d->id ? 'selected' : '' }}>
                                    {{ $d->design_name }} – {{ $d->design_version }}{{ $d->is_current ? ' ✓' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            @endif

            <div class="col-12">
                <label class="form-label fw-semibold">Notes</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes', $order->notes) }}</textarea>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle me-1"></i>Update Order</button>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const unitPrice = {{ $order->unit_price }};
document.getElementById('quantity').addEventListener('input', function() {
    const total = unitPrice * (parseInt(this.value) || 0);
    document.getElementById('total_display').value = '₹' + total.toFixed(2);
});
</script>
@endpush
