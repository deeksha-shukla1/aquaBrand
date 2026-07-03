@extends('layouts.app')
@section('title', 'Revenue Report')
@section('page-title', 'Revenue Report')

@section('content')
<div class="page-header d-flex align-items-center justify-content-between">
    <h5 class="mb-0 fw-bold">Revenue Report</h5>
    <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
</div>

<div class="table-card p-3 mb-3">
    <form action="{{ route('reports.revenue') }}" method="GET" class="row g-2">
        <div class="col-md-2">
            <label class="form-label form-label-sm mb-1">From Date</label>
            <input type="date" name="from" class="form-control form-control-sm" value="{{ $from }}">
        </div>
        <div class="col-md-2">
            <label class="form-label form-label-sm mb-1">To Date</label>
            <input type="date" name="to" class="form-control form-control-sm" value="{{ $to }}">
        </div>
        <div class="col-auto d-flex align-items-end">
            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
            <a href="{{ route('reports.revenue') }}" class="btn btn-sm btn-secondary ms-1">Reset</a>
        </div>
        <div class="col-auto ms-auto d-flex align-items-end">
            <span class="badge bg-success fs-6">₹{{ number_format($totalRevenue, 2) }} Revenue</span>
        </div>
    </form>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="fs-3 fw-bold text-success">₹{{ number_format($totalRevenue, 2) }}</div>
            <div class="text-muted">Total Revenue</div>
        </div>
    </div>
    @foreach($revenueByMode as $mode => $amount)
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="fs-4 fw-bold text-primary">₹{{ number_format($amount, 2) }}</div>
            <div class="text-muted">{{ ucwords(str_replace('_', ' ', $mode)) }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Monthly Breakdown --}}
@if($revenueByMonth->count())
<div class="table-card p-3 mb-3">
    <h6 class="fw-bold mb-3">Revenue by Month</h6>
    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0">
            <thead class="table-light">
                <tr>
                    @foreach($revenueByMonth as $month => $amount)
                    <th class="text-center">{{ $month }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <tr>
                    @foreach($revenueByMonth as $month => $amount)
                    <td class="text-center fw-bold text-success">₹{{ number_format($amount, 2) }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endif

{{-- Payments Table --}}
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Payment No.</th><th>Customer</th><th>Amount</th><th>Mode</th><th>Date</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $p->payment_number }}</td>
                    <td>{{ $p->customer->company_name }}</td>
                    <td class="fw-bold text-success">₹{{ number_format($p->amount, 2) }}</td>
                    <td><span class="badge bg-info text-dark">{{ $p->payment_mode_label }}</span></td>
                    <td>{{ $p->payment_date->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No payments in this period.</td></tr>
                @endforelse
            </tbody>
            @if($payments->count())
            <tfoot class="table-light">
                <tr><th colspan="3">Total Revenue</th><th class="text-success fw-bold">₹{{ number_format($totalRevenue, 2) }}</th><th colspan="2"></th></tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
