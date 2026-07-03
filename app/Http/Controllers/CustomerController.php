<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('company_name', 'like', "%{$request->search}%")
                  ->orWhere('customer_code', 'like', "%{$request->search}%")
                  ->orWhere('contact_person', 'like', "%{$request->search}%")
                  ->orWhere('mobile', 'like', "%{$request->search}%");
            });
        }
        if ($request->filled('type')) {
            $query->where('customer_type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $customers = $query->latest()->paginate(15);
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        $code = Customer::generateCode();
        return view('customers.create', compact('code'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name'    => 'required|string|max:200',
            'contact_person'  => 'required|string|max:100',
            'mobile'          => 'required|string|max:15',
            'email'           => 'nullable|email',
            'gst_number'      => 'nullable|string|max:20',
            'address'         => 'required|string',
            'customer_type'   => 'required|in:hotel,restaurant,hospital,school,corporate_office,event_organizer,distributor,other',
            'status'          => 'required|in:active,inactive',
        ]);

        Customer::create([
            'customer_code'   => Customer::generateCode(),
            'company_name'    => $request->company_name,
            'contact_person'  => $request->contact_person,
            'mobile'          => $request->mobile,
            'email'           => $request->email,
            'gst_number'      => $request->gst_number,
            'address'         => $request->address,
            'customer_type'   => $request->customer_type,
            'status'          => $request->status,
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer added successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['orders.product', 'payments']);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'company_name'   => 'required|string|max:200',
            'contact_person' => 'required|string|max:100',
            'mobile'         => 'required|string|max:15',
            'email'          => 'nullable|email',
            'gst_number'     => 'nullable|string|max:20',
            'address'        => 'required|string',
            'customer_type'  => 'required|in:hotel,restaurant,hospital,school,corporate_office,event_organizer,distributor,other',
            'status'         => 'required|in:active,inactive',
        ]);

        $customer->update($request->except(['_token', '_method', 'customer_code']));
        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }

    public function orderHistory(Customer $customer)
    {
        $orders = $customer->orders()->with('product')->latest()->get();
        return view('customers.orders', compact('customer', 'orders'));
    }

    public function paymentHistory(Customer $customer)
    {
        $payments = $customer->payments()->with('order')->latest()->get();
        return view('customers.payments', compact('customer', 'payments'));
    }
}
