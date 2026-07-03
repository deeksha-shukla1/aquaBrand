@extends('layouts.app')
@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="row justify-content-center">
<div class="col-md-6">
<div class="table-card p-4">
    <h5 class="fw-bold mb-4">Edit User</h5>
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
            <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $user->mobile) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
            <select name="role" class="form-select" required>
                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                <option value="sales_executive" {{ old('role', $user->role) == 'sales_executive' ? 'selected' : '' }}>Sales Executive</option>
                <option value="accounts_executive" {{ old('role', $user->role) == 'accounts_executive' ? 'selected' : '' }}>Accounts Executive</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">New Password <small class="text-muted">(leave blank to keep current)</small></label>
            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>
        <button type="submit" class="btn btn-warning"><i class="bi bi-check-circle me-1"></i>Update User</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
</div>
</div>
@endsection
