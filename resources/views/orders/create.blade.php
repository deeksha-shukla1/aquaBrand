@extends('layouts.app')
@section('title', 'Create Order')
@section('page-title', 'Create Order')

@section('content')
<div class="page-header"><h5 class="mb-0 fw-bold">Create New Order</h5></div>
<div class="table-card p-4">
    <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Customer <span class="text-danger">*</span></label>
                <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                    <option value="">Select Customer</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->company_name }} ({{ $c->customer_code }})</option>
                    @endforeach
                </select>
                @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Product <span class="text-danger">*</span></label>
                <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                    <option value="">Select Product</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}"
                            data-price="{{ $p->unit_price }}"
                            data-type="{{ $p->product_type }}"
                            {{ old('product_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->product_name }} ({{ $p->bottle_capacity }}) – ₹{{ number_format($p->unit_price,2) }}
                        </option>
                    @endforeach
                </select>
                @error('product_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror"
                       value="{{ old('quantity', 1) }}" min="1" required>
                @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Unit Price (₹)</label>
                <input type="text" id="unit_price_display" class="form-control" readonly placeholder="Auto-filled">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Total Amount (₹)</label>
                <input type="text" id="total_display" class="form-control fw-bold" readonly placeholder="Auto-calculated">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Order Date <span class="text-danger">*</span></label>
                <input type="date" name="order_date" class="form-control" value="{{ old('order_date', date('Y-m-d')) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Delivery Date</label>
                <input type="date" name="delivery_date" class="form-control" value="{{ old('delivery_date') }}">
            </div>

            {{-- Custom Order Fields --}}
            <div class="col-12" id="customFields" style="display:none">
                <hr><h6 class="fw-bold text-primary"><i class="bi bi-image me-2"></i>Custom Order Details</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Label Type</label>
                        <select name="label_type_id" class="form-select">
                            <option value="">Select Label Type</option>
                            @foreach($labelTypes as $lt)
                                <option value="{{ $lt->id }}" {{ old('label_type_id') == $lt->id ? 'selected' : '' }}>{{ $lt->label_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Label Design <small class="text-muted">(select customer first)</small></label>
                        <select name="label_design_id" id="label_design_id" class="form-select">
                            <option value="">Select Design Version</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Notes</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Any special instructions...">{{ old('notes') }}</textarea>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-circle me-1"></i>Create Order</button>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Designs per customer (pre-loaded)
const designs = @json(json_decode($designsJson, true));

function calcTotal() {
    const product = document.getElementById('product_id');
    const qty     = parseInt(document.getElementById('quantity').value) || 0;
    const option  = product.options[product.selectedIndex];
    const price   = parseFloat(option.dataset.price) || 0;
    const isCustom = option.dataset.type === 'custom';

    document.getElementById('unit_price_display').value = price ? '₹' + price.toFixed(2) : '';
    document.getElementById('total_display').value = price ? '₹' + (price * qty).toFixed(2) : '';
    document.getElementById('customFields').style.display = isCustom ? 'block' : 'none';
}

function loadDesigns() {
    const customerId = document.getElementById('customer_id').value;
    const sel = document.getElementById('label_design_id');
    sel.innerHTML = '<option value="">Select Design Version</option>';
    if (designs[customerId]) {
        designs[customerId].forEach(d => {
            const opt = document.createElement('option');
            opt.value = d.id;
            opt.textContent = d.design_name + ' – ' + d.design_version + (d.is_current ? ' ✓ Current' : '');
            sel.appendChild(opt);
        });
    }
}

document.getElementById('product_id').addEventListener('change', calcTotal);
document.getElementById('quantity').addEventListener('input', calcTotal);
document.getElementById('customer_id').addEventListener('change', loadDesigns);
calcTotal();
</script>
@endpush
