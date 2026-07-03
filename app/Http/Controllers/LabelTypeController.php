<?php

namespace App\Http\Controllers;

use App\Models\LabelType;
use Illuminate\Http\Request;

class LabelTypeController extends Controller
{
    public function index()
    {
        $labelTypes = LabelType::latest()->get();
        return view('labels.types-index', compact('labelTypes'));
    }

    public function create()
    {
        return view('labels.types-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'label_name'  => 'required|string|max:100|unique:label_types',
            'description' => 'nullable|string',
        ]);

        LabelType::create($request->all());
        return redirect()->route('label-types.index')->with('success', 'Label type created successfully.');
    }

    public function show(LabelType $labelType)
    {
        return view('labels.types-show', compact('labelType'));
    }

    public function edit(LabelType $labelType)
    {
        return view('labels.types-edit', compact('labelType'));
    }

    public function update(Request $request, LabelType $labelType)
    {
        $request->validate([
            'label_name'  => 'required|string|max:100|unique:label_types,label_name,' . $labelType->id,
            'description' => 'nullable|string',
        ]);

        $labelType->update($request->all());
        return redirect()->route('label-types.index')->with('success', 'Label type updated successfully.');
    }

    public function destroy(LabelType $labelType)
    {
        $labelType->delete();
        return redirect()->route('label-types.index')->with('success', 'Label type deleted.');
    }
}
