<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Units as ModelsUnits;
use Illuminate\Http\Request;

class Units extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $units = ModelsUnits::all();
        return view('backend.pages.units.index', compact('units'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'short_code' => 'required',
        ]);

        $data = $request->all();
        ModelsUnits::create($data);
        session()->flash('success', 'Unit created successfully.');
        return redirect()->route('admin.units.index')->with('success', 'Unit created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'short_code' => 'required',
            'status' => 'nullable|in:0,1',
        ]);

        $data = $request->all();
        $unit = ModelsUnits::findOrFail($id);
        $unit->update($data);

        return redirect()->route('admin.units.index')->with('success', 'Unit updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $isUsed = Product::whereRaw("FIND_IN_SET(?, unit)", [$id])
            ->exists();

        if ($isUsed) {
            return redirect()->route('admin.units.index')
                ->with('error', 'Cannot delete! This unit is used in a product.');
        }
        $unit = ModelsUnits::findOrFail($id);
        $unit->delete();

        return redirect()->route('admin.units.index')->with('success', 'Unit deleted successfully.');
    }
}
