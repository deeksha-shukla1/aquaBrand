<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\LabelDesign;
use App\Models\LabelType;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('customer', 'product');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }
        if ($request->filled('search')) {
            $query->where('order_number', 'like', "%{$request->search}%");
        }
        $orders    = $query->latest()->paginate(15);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get();
        return view('orders.index', compact('orders', 'customers'));
    }

    public function create()
    {
        $customers   = Customer::where('status', 'active')->orderBy('company_name')->get();
        $products    = Product::where('status', 'active')->orderBy('product_name')->get();
        $labelTypes  = LabelType::orderBy('label_name')->get();
        $designsJson = LabelDesign::with('customer')->get()->groupBy('customer_id')->toJson();
        return view('orders.create', compact('customers', 'products', 'labelTypes', 'designsJson'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'     => 'required|exists:customers,id',
            'product_id'      => 'required|exists:products,id',
            'quantity'        => 'required|integer|min:1',
            'order_date'      => 'required|date',
            'delivery_date'   => 'nullable|date|after_or_equal:order_date',
            'notes'           => 'nullable|string',
            'label_type_id'   => 'nullable|exists:label_types,id',
            'label_design_id' => 'nullable|exists:label_designs,id',
        ]);

        $product     = Product::findOrFail($request->product_id);
        $totalAmount = $product->unit_price * $request->quantity;

        $order = Order::create([
            'order_number'    => Order::generateNumber(),
            'order_date'      => $request->order_date,
            'customer_id'     => $request->customer_id,
            'product_id'      => $request->product_id,
            'quantity'        => $request->quantity,
            'unit_price'      => $product->unit_price,
            'total_amount'    => $totalAmount,
            'delivery_date'   => $request->delivery_date,
            'notes'           => $request->notes,
            'label_type_id'   => $request->label_type_id,
            'label_design_id' => $request->label_design_id,
            'status'          => 'pending',
        ]);

        // Auto-generate invoice
        Invoice::create([
            'invoice_number' => Invoice::generateNumber(),
            'invoice_date'   => now()->toDateString(),
            'customer_id'    => $order->customer_id,
            'order_id'       => $order->id,
            'total_amount'   => $order->total_amount,
        ]);

        return redirect()->route('orders.show', $order)->with('success', 'Order created successfully. Invoice generated.');
    }

    public function show(Order $order)
    {
        $order->load('customer', 'product', 'labelType', 'labelDesign', 'payments', 'invoice');
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $customers    = Customer::where('status', 'active')->orderBy('company_name')->get();
        $products     = Product::where('status', 'active')->orderBy('product_name')->get();
        $labelTypes   = LabelType::orderBy('label_name')->get();
        $labelDesigns = LabelDesign::where('customer_id', $order->customer_id)->get();
        return view('orders.edit', compact('order', 'customers', 'products', 'labelTypes', 'labelDesigns'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'quantity'        => 'required|integer|min:1',
            'delivery_date'   => 'nullable|date',
            'notes'           => 'nullable|string',
            'label_type_id'   => 'nullable|exists:label_types,id',
            'label_design_id' => 'nullable|exists:label_designs,id',
        ]);

        $totalAmount = $order->unit_price * $request->quantity;
        $order->update([
            'quantity'        => $request->quantity,
            'total_amount'    => $totalAmount,
            'delivery_date'   => $request->delivery_date,
            'notes'           => $request->notes,
            'label_type_id'   => $request->label_type_id,
            'label_design_id' => $request->label_design_id,
        ]);

        if ($order->invoice) {
            $order->invoice->update(['total_amount' => $totalAmount]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,in_production,ready,delivered,closed']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated to ' . $order->status_label . '.');
    }
}
