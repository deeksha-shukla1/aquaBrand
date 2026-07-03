@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
.stat-icon-blue { background: rgba(13,110,253,.12); color: #0d6efd; }
.stat-icon-green { background: rgba(25,135,84,.12); color: #198754; }
.stat-icon-orange { background: rgba(253,126,20,.12); color: #fd7e14; }
.stat-icon-red { background: rgba(220,53,69,.12); color: #dc3545; }
.stat-icon-teal { background: rgba(32,201,151,.12); color: #20c997; }
.stat-icon-purple { background: rgba(111,66,193,.12); color: #6f42c1; }
</style>
@endpush

@section('content')
{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-2">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="icon stat-icon-blue"><i class="bi bi-people"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ $data['totalCustomers'] }}</div>
                    <div class="text-muted small">Customers</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="icon stat-icon-teal"><i class="bi bi-cart3"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ $data['totalOrders'] }}</div>
                    <div class="text-muted small">Total Orders</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="icon stat-icon-orange"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ $data['pendingOrders'] }}</div>
                    <div class="text-muted small">Pending</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="icon stat-icon-green"><i class="bi bi-check-circle"></i></div>
                <div>
                    <div class="fs-4 fw-bold">{{ $data['deliveredOrders'] }}</div>
                    <div class="text-muted small">Delivered</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="icon stat-icon-purple"><i class="bi bi-currency-rupee"></i></div>
                <div>
                    <div class="fs-4 fw-bold">₹{{ number_format($data['totalRevenue'], 0) }}</div>
                    <div class="text-muted small">Revenue</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="icon stat-icon-red"><i class="bi bi-exclamation-triangle"></i></div>
                <div>
                    <div class="fs-4 fw-bold">₹{{ number_format($data['outstanding'], 0) }}</div>
                    <div class="text-muted small">Outstanding</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Charts --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="table-card p-3">
            <h6 class="fw-semibold mb-3">Monthly Orders (Last 6 Months)</h6>
            <canvas id="ordersChart" height="200"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="table-card p-3">
            <h6 class="fw-semibold mb-3">Monthly Revenue (Last 6 Months)</h6>
            <canvas id="revenueChart" height="200"></canvas>
        </div>
    </div>
</div>

{{-- Recent Orders --}}
<div class="table-card">
    <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
        <h6 class="fw-semibold mb-0">Recent Orders</h6>
        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Order No.</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td><a href="{{ route('orders.show', $order) }}" class="text-decoration-none fw-semibold">{{ $order->order_number }}</a></td>
                    <td>{{ $order->customer->company_name }}</td>
                    <td>{{ $order->product->product_name }}</td>
                    <td>{{ number_format($order->quantity) }}</td>
                    <td>₹{{ number_format($order->total_amount, 2) }}</td>
                    <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                    <td>{{ $order->order_date->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
const monthlyOrders  = @json($monthlyOrders);
const monthlyRevenue = @json($monthlyRevenue);

const monthNames = ['', 'Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const orderLabels = monthlyOrders.map(r => monthNames[r.month] + ' ' + r.year);
const orderData   = monthlyOrders.map(r => r.count);
const revLabels   = monthlyRevenue.map(r => monthNames[r.month] + ' ' + r.year);
const revData     = monthlyRevenue.map(r => parseFloat(r.total));

new Chart(document.getElementById('ordersChart'), {
    type: 'bar',
    data: { labels: orderLabels, datasets: [{ label: 'Orders', data: orderData, backgroundColor: 'rgba(13,110,253,.7)', borderRadius: 6 }] },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
});

new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: { labels: revLabels, datasets: [{ label: 'Revenue (₹)', data: revData, borderColor: '#198754', backgroundColor: 'rgba(25,135,84,.1)', fill: true, tension: .4 }] },
    options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
