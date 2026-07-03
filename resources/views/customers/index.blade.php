@extends('layouts.app')
@section('title', 'Customers')
@section('page-title', 'Customer Management')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h5 class="mb-0 fw-bold">Customers</h5>
        <small class="text-muted">Manage all customers</small>
    </div>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Add Customer
    </a>
</div>

{{-- Filters --}}
<div class="table-card p-3 mb-3">
    <form action="{{ route('customers.index') }}" method="GET" class="row g-2">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, code, contact..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select form-select-sm">
                <option value="">All Types</option>
                @foreach(['hotel','restaurant','hospital','school','corporate_office','event_organizer','distributor','other'] as $type)
                    <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$type)) }}</option>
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
        <div class="col-md-auto">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="{{ route('customers.index') }}" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Code</th><th>Company</th><th>Contact Person</th><th>Mobile</th>
                    <th>Type</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td><span class="badge bg-secondary">{{ $customer->customer_code }}</span></td>
                    <td class="fw-semibold">{{ $customer->company_name }}</td>
                    <td>{{ $customer->contact_person }}</td>
                    <td>{{ $customer->mobile }}</td>
                    <td>{{ $customer->customer_type_label }}</td>
                    <td>
                        <span class="badge bg-{{ $customer->status === 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($customer->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline-info" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="{{ route('customers.orders', $customer) }}" class="btn btn-outline-primary" title="Orders"><i class="bi bi-cart3"></i></a>
                            <a href="{{ route('customers.payments', $customer) }}" class="btn btn-outline-success" title="Payments"><i class="bi bi-cash"></i></a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Delete this customer?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($customers->hasPages())
    <div class="p-3 border-top">{{ $customers->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
