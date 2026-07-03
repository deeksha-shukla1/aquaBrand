<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('customer', 'order')->latest()->paginate(15);
        return view('invoices.index', compact('invoices'));
    }

    public function show(Order $order)
    {
        $order->load('customer', 'product', 'labelType', 'labelDesign', 'payments', 'invoice');
        if (!$order->invoice) {
            return back()->with('error', 'Invoice not found for this order.');
        }
        return view('invoices.show', compact('order'));
    }

    public function downloadPdf(Order $order)
    {
        $order->load('customer', 'product', 'labelType', 'payments', 'invoice');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('invoices.pdf', compact('order'));
        return $pdf->download('Invoice-' . ($order->invoice->invoice_number ?? $order->order_number) . '.pdf');
    }

    public function print(Order $order)
    {
        $order->load('customer', 'product', 'labelType', 'payments', 'invoice');
        return view('invoices.print', compact('order'));
    }
}
