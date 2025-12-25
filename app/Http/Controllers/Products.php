<?php

namespace App\Http\Controllers;

use App\Models\Product as ModelsProduct;
use App\Models\Units;
use Illuminate\Http\Request;

class Products extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = ModelsProduct::all()->map(function ($product) {

            $units  = explode(',', $product->unit);
            $prices = explode(',', $product->price);

            $unitPricePairs = [];

            foreach ($units as $index => $u) {
                $unitName = Units::find($u)->name ?? $u;
                $unitPricePairs[] = $unitName . ' : ' . ($prices[$index] ?? '-');
            }

            // Add a formatted string
            $product->unit_price = implode(', ', $unitPricePairs);

            return $product;
        });

        return view('backend.pages.products.index', compact('products'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $units = Units::where('status', 1)->get();
        return view('backend.pages.products.add', compact('units'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|max:255',
            'description' => 'required|max:2000',
            'units'       => 'required|array',
            'prices'      => 'required|array',
            'image' => 'nullable|mimes:jpg,jpeg,png,webp,avif|max:1024',

        ]);

        // Convert array to comma separated string
        $unitsString  = implode(',', $request->units);
        $pricesString = implode(',', $request->prices);


        $productCode = $this->generateProductId();
        if ($request->hasFile('image')) {
            $image      = $request->file('image');
            $imageName  = $productCode . '.' . $image->getClientOriginalExtension();
            $imagePath  = public_path('uploads/products/');
            $image->move($imagePath, $imageName);
        } else {
            $imageName = null;
        }
        ModelsProduct::create([
            'product_id' => $productCode,
            'name'         => $request->name,
            'description'  => $request->description,
            'unit'         => $unitsString,
            'price'        => $pricesString,
            'image'        => $imageName,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }


    private function generateProductId()
    {
        // Get last product ID
        $lastProduct = ModelsProduct::orderBy('id', 'DESC')->first();

        if (!$lastProduct) {
            return 'PRO0001';
        }

        // Extract numeric part → from PRO0025 → 25
        $number = intval(substr($lastProduct->product_id, 3));

        // Increase by 1
        $newNumber = $number + 1;

        // Format again to PRO00XX
        return 'PRO' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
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
    public function edit(string $id)
    {
        $product = ModelsProduct::findOrFail($id);
        $units = Units::where('status', 1)->get();
        return view('backend.pages.products.edit', compact('product', 'units'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'        => 'required|max:255',
            'description' => 'required',
            'units'       => 'required|array',
            'prices'      => 'required|array',
            'image' => 'nullable|mimes:jpg,jpeg,png,webp,avif|max:1024',
            'status'      => 'nullable|in:0,1',
        ]);
        if (count($request->units) !== count(array_unique($request->units))) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Duplicate units are not allowed in a single product.');
        }
        // Convert arrays to comma-separated strings
        $unitsString  = implode(',', $request->units);
        $pricesString = implode(',', $request->prices);
        $product = ModelsProduct::findOrFail($id);
        $imageName = $product->image;

        if ($request->hasFile('image')) {

            $image       = $request->file('image');
            $imageName   = $product->id . '.' . $image->getClientOriginalExtension();
            $imagePath   = public_path('uploads/products/');

            // Delete old image if exists
            if ($product->image && file_exists($imagePath . $product->image)) {
                unlink($imagePath . $product->image);
            }

            $image->move($imagePath, $imageName);
        }

        // Update product
        ModelsProduct::where('id', $id)->update([
            'name'        => $request->name,
            'description' => $request->description,
            'unit'        => $unitsString,
            'price'       => $pricesString,
            'status'      => $request->status ?? 0,
            'image'       => $imageName,
            'updated_at'  => now(),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = ModelsProduct::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}
