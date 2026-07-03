<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\LabelDesign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LabelDesignController extends Controller
{
    public function index(Request $request)
    {
        $query = LabelDesign::with('customer');
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }
        $designs = $query->latest()->paginate(15);
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get();
        return view('labels.index', compact('designs', 'customers'));
    }

    public function create()
    {
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get();
        return view('labels.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'    => 'required|exists:customers,id',
            'design_name'    => 'required|string|max:200',
            'design_version' => 'required|string|max:20',
            'file'           => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'remarks'        => 'nullable|string',
            'is_current'     => 'nullable|boolean',
        ]);

        $file     = $request->file('file');
        $path     = $file->store('labels', 'public');
        $fileType = strtolower($file->getClientOriginalExtension());

        // If marked current, un-mark others for same customer
        if ($request->boolean('is_current')) {
            LabelDesign::where('customer_id', $request->customer_id)
                ->update(['is_current' => false]);
        }

        LabelDesign::create([
            'customer_id'    => $request->customer_id,
            'design_name'    => $request->design_name,
            'design_version' => $request->design_version,
            'file_path'      => $path,
            'file_type'      => $fileType,
            'remarks'        => $request->remarks,
            'is_current'     => $request->boolean('is_current'),
        ]);

        return redirect()->route('label-designs.index')->with('success', 'Label design uploaded successfully.');
    }

    public function show(LabelDesign $labelDesign)
    {
        $history = LabelDesign::where('customer_id', $labelDesign->customer_id)
            ->orderByDesc('created_at')->get();
        return view('labels.show', compact('labelDesign', 'history'));
    }

    public function edit(LabelDesign $labelDesign)
    {
        $customers = Customer::where('status', 'active')->orderBy('company_name')->get();
        return view('labels.edit', compact('labelDesign', 'customers'));
    }

    public function update(Request $request, LabelDesign $labelDesign)
    {
        $request->validate([
            'design_name'    => 'required|string|max:200',
            'design_version' => 'required|string|max:20',
            'file'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'remarks'        => 'nullable|string',
            'is_current'     => 'nullable|boolean',
        ]);

        $data = $request->only(['design_name', 'design_version', 'remarks']);
        $data['is_current'] = $request->boolean('is_current');

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($labelDesign->file_path);
            $file = $request->file('file');
            $data['file_path'] = $file->store('labels', 'public');
            $data['file_type'] = strtolower($file->getClientOriginalExtension());
        }

        if ($data['is_current']) {
            LabelDesign::where('customer_id', $labelDesign->customer_id)
                ->where('id', '!=', $labelDesign->id)
                ->update(['is_current' => false]);
        }

        $labelDesign->update($data);
        return redirect()->route('label-designs.index')->with('success', 'Label design updated.');
    }

    public function destroy(LabelDesign $labelDesign)
    {
        Storage::disk('public')->delete($labelDesign->file_path);
        $labelDesign->delete();
        return redirect()->route('label-designs.index')->with('success', 'Label design deleted.');
    }
}
