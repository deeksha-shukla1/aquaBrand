@extends('layouts.app')
@section('title', 'Customer Report')
@section('page-title', 'Customer Report')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h5 class="mb-0 fw-bold">Customer Report</h5>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
</div>

<div class="table-card p-3 mb-3">
    <form action="{{ route('reports.customers') }}" method="GET" class="row g-2">
        <div class="col-md-3">
            <select name="type" class="form-select form-select-sm">
                <option value="">All Types</option>
                @foreach(['hotel','restaurant','hospital','school','corporate_office','event_organizer','distributor','other'] as $t)
                    <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$t)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="{{ route('reports.customers') }}" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
        <div class="col-auto ms-auto">
            <span class="badge bg-primary fs-6">{{ $customers->count() }} Customers</span>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Code</th><th>Company</th><th>Contact</th><th>Mobile</th><th>Type</th><th>Orders</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge bg-secondary">{{ $customer->customer_code }}</span></td>
                    <td class="fw-semibold">{{ $customer->company_name }}</td>
                    <td>{{ $customer->contact_person }}</td>
                    <td>{{ $customer->mobile }}</td>
                    <td>{{ $customer->customer_type_label }}</td>
                    <td><span class="badge bg-info text-dark">{{ $customer->orders_count }}</span></td>
                    <td><span class="badge bg-{{ $customer->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($customer->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
