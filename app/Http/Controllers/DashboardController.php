<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalCustomers'  => Customer::where('status', 'active')->count(),
            'totalOrders'     => Order::count(),
            'pendingOrders'   => Order::where('status', 'pending')->count(),
            'deliveredOrders' => Order::where('status', 'delivered')->count(),
            'totalRevenue'    => Payment::sum('amount'),
            'outstanding'     => Order::whereNotIn('status', ['closed'])
                                    ->get()
                                    ->sum('outstanding_amount'),
        ];

        // Monthly orders for chart (last 6 months)
        $monthlyOrders = Order::selectRaw('MONTH(order_date) as month, YEAR(order_date) as year, COUNT(*) as count')
            ->where('order_date', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Monthly revenue for chart (last 6 months)
        $monthlyRevenue = Payment::selectRaw('MONTH(payment_date) as month, YEAR(payment_date) as year, SUM(amount) as total')
            ->where('payment_date', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $recentOrders = Order::with('customer', 'product')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.index', compact('data', 'monthlyOrders', 'monthlyRevenue', 'recentOrders'));
    }
}
