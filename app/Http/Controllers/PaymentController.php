<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('customer', 'order');
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }
        if ($request->filled('mode')) {
            $query->where('payment_mode', $request->mode);
        }
        $payments  = $query->latest()->paginate(15);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get();
        return view('payments.index', compact('payments', 'customers'));
    }

    public function create(Request $request)
    {
        $customers     = Customer::where('status', 'active')->orderBy('company_name')->get();
        $selectedOrder = $request->filled('order_id') ? Order::find($request->order_id) : null;

        // Pass all open orders as JSON for JS to use
        $allOrdersJson = Order::with('payments')
            ->whereNotIn('status', ['closed'])
            ->get()
            ->map(function ($o) {
                return [
                    'id'          => $o->id,
                    'customer_id' => $o->customer_id,
                    'order_number'=> $o->order_number,
                    'total_amount'=> $o->total_amount,
                    'outstanding' => $o->outstanding_amount,
                ];
            })->toJson();

        return view('payments.create', compact('customers', 'selectedOrder', 'allOrdersJson'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'  => 'required|exists:customers,id',
            'order_id'     => 'required|exists:orders,id',
            'payment_date' => 'required|date',
            'amount'       => 'required|numeric|min:0.01',
            'payment_mode' => 'required|in:cash,upi,bank_transfer,cheque',
            'remarks'      => 'nullable|string',
        ]);

        Payment::create([
            'payment_number' => Payment::generateNumber(),
            'payment_date'   => $request->payment_date,
            'customer_id'    => $request->customer_id,
            'order_id'       => $request->order_id,
            'amount'         => $request->amount,
            'payment_mode'   => $request->payment_mode,
            'remarks'        => $request->remarks,
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load('customer', 'order');
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get();
        $orders    = Order::where('customer_id', $payment->customer_id)->get();
        return view('payments.edit', compact('payment', 'customers', 'orders'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'payment_date' => 'required|date',
            'amount'       => 'required|numeric|min:0.01',
            'payment_mode' => 'required|in:cash,upi,bank_transfer,cheque',
            'remarks'      => 'nullable|string',
        ]);

        $payment->update($request->only(['payment_date', 'amount', 'payment_mode', 'remarks']));
        return redirect()->route('payments.index')->with('success', 'Payment updated successfully.');
    }
}
