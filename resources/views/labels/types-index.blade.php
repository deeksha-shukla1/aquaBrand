@extends('layouts.app')
@section('title', 'Label Types')
@section('page-title', 'Label Type Management')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <div><h5 class="mb-0 fw-bold">Label Types</h5></div>
    <a href="{{ route('label-types.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i>Add Label Type</a>
</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Label Name</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse($labelTypes as $lt)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $lt->label_name }}</td>
                    <td>{{ $lt->description ?? '–' }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('label-types.edit', $lt) }}" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('label-types.destroy', $lt) }}" method="POST" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No label types found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
