@extends('layouts.app')
@section('title', 'User Details')
@section('page-title', 'User Details')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0 fw-bold">{{ $user->name }}</h5>
    <div class="d-flex gap-2">
        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <a href="{{ route('users.index') }}" class="btn btn-sm btn-secondary">Back</a>
    </div>
</div>

<div class="row justify-content-center">
<div class="col-md-6">
<div class="table-card p-4">
    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-person-circle me-2"></i>User Information</h6>
    <table class="table table-borderless table-sm mb-0">
        <tr><th width="40%">Full Name</th><td class="fw-semibold">{{ $user->name }}</td></tr>
        <tr><th>Email</th><td>{{ $user->email }}</td></tr>
        <tr><th>Mobile</th><td>{{ $user->mobile ?? '–' }}</td></tr>
        <tr><th>Role</th>
            <td><span class="badge bg-primary">{{ $user->getRoleLabel() }}</span></td>
        </tr>
        <tr><th>Status</th>
            <td>
                <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                </span>
            </td>
        </tr>
        <tr><th>Created</th><td>{{ $user->created_at->format('d M Y') }}</td></tr>
    </table>
</div>
</div>
</div>
@endsection
