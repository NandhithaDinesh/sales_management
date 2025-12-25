<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sales as ModelsSales;
use App\Models\SalesItems;
use App\Models\Units;
use Illuminate\Http\Request;

class Sales extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sales = ModelsSales::all();
        return view('backend.pages.sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('backend.pages.sales.add', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // create sales
        $invoiceNo = $this->generateInvoiceNo();
        $sales = ModelsSales::create([
            'invoice_no'     => $invoiceNo,
            'customer_name'  => $request->customer_name,
            'sale_date'     => $request->sales_date,
            'total_amount'   => $request->total_amount,
            'quantity' => $request->total_quantity,
        ]);

        // insert sales items
        foreach ($request->product_id as $i => $productId) {
            SalesItems::create([
                'invoice_no'     => $invoiceNo,
                'product_id' => $productId,
                'unit_id'   => $request->unit_id[$i],
                'price'     => $request->price[$i],
                'quantity'  => $request->quantity[$i],
                'total'     => $request->total[$i],
            ]);
        }

        return redirect()->route('admin.sales.index')->with('success', 'Invoice Saved!');
    }

    public function getUnits($productId)
    {
        $product = Product::find($productId);

        $units = explode(',', $product->unit);
        $prices = explode(',', $product->price);

        // return unit + price pairs
        $response = [];

        foreach ($units as $i => $u) {
            $unit = Units::find($u);
            $response[] = [
                'unit_id' => $u,
                'unit_name' => $unit->name,
                'price' => $prices[$i]
            ];
        }

        return response()->json($response);
    }
    private function generateInvoiceNo()
    {
        $last = ModelsSales::orderBy('id', 'DESC')->first();

        if (!$last) {
            return "INV0001";
        }

        $number = intval(substr($last->invoice_no, 3)) + 1;

        return "INV" . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $sale = ModelsSales::where('id', $id)->firstOrFail();

        $items = SalesItems::where('invoice_no', $sale->invoice_no)
            ->with(['product', 'unit'])
            ->get();

        return response()->json([
            'sale' => $sale,
            'items' => $items
        ]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
