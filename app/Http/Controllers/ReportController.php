<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function customers(Request $request)
    {
        $customers = Customer::withCount('orders')
            ->with('orders')
            ->when($request->type, fn($q) => $q->where('customer_type', $request->type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->get();
        return view('reports.customers', compact('customers'));
    }

    public function orders(Request $request)
    {
        $query = Order::with('customer', 'product')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->from, fn($q) => $q->where('order_date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->where('order_date', '<=', $request->to));
        $orders = $query->latest()->get();
        return view('reports.orders', compact('orders'));
    }

    public function payments(Request $request)
    {
        $query = Payment::with('customer', 'order')
            ->when($request->customer_id, fn($q) => $q->where('customer_id', $request->customer_id))
            ->when($request->mode, fn($q) => $q->where('payment_mode', $request->mode))
            ->when($request->from, fn($q) => $q->where('payment_date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->where('payment_date', '<=', $request->to));
        $payments = $query->latest()->get();
        $totalAmount = $payments->sum('amount');
        $customers = Customer::orderBy('company_name')->get();
        return view('reports.payments', compact('payments', 'totalAmount', 'customers'));
    }

    public function outstanding(Request $request)
    {
        $orders = Order::with('customer', 'product', 'payments')
            ->whereNotIn('status', ['closed'])
            ->when($request->customer_id, fn($q) => $q->where('customer_id', $request->customer_id))
            ->get()
            ->filter(fn($o) => $o->outstanding_amount > 0);
        $customers = Customer::orderBy('company_name')->get();
        $totalOutstanding = $orders->sum('outstanding_amount');
        return view('reports.outstanding', compact('orders', 'totalOutstanding', 'customers'));
    }

    public function revenue(Request $request)
    {
        $from = $request->from ?? now()->startOfMonth()->toDateString();
        $to   = $request->to   ?? now()->toDateString();

        $payments = Payment::with('customer')
            ->whereBetween('payment_date', [$from, $to])
            ->latest('payment_date')
            ->get();

        $totalRevenue    = $payments->sum('amount');
        $revenueByMode   = $payments->groupBy('payment_mode')->map->sum('amount');
        $revenueByMonth  = $payments->groupBy(fn($p) => $p->payment_date->format('M Y'))
            ->map->sum('amount');

        return view('reports.revenue', compact('payments', 'totalRevenue', 'revenueByMode', 'revenueByMonth', 'from', 'to'));
    }
}
