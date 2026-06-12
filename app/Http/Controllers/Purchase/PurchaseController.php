<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase\Purchase;
use App\Models\Purchase\PurchaseDetail;
use App\Models\Purchase\Supplier; // Assuming you have a Supplier model
use App\Models\Inventory\Product;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    /**
     * Display a listing of purchases.
     */
   public function index()
{
    $purchases = DB::table('purchases as p')
        ->join('suppliers as s', 's.id', '=', 'p.supplier_id')
        ->select(
            'p.id', 
            'p.purchase_date', 
            'p.purchase_total', 
            'p.paid_amount', // Add this line
            'p.shipping_address', 
            's.name as supplier'
        )
        ->orderBy('p.id', 'desc')
        ->get();

    return view("pages.purchase.purchase.index", ["purchases" => $purchases]);
}

    /**
     * Show the form for creating a new purchase.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();       

        return view("pages.purchase.purchase.create", [
            "suppliers" => $suppliers, 
            "products" => $products
        ]);
    }

    /**
     * Store a newly created purchase in storage.
     */
    public function store(Request $request)
    {
        // Logic for saving via standard Form Post (if not using the API)
        // Usually, for complex orders, you would use the API store logic we wrote earlier
    }

    /**
     * Display the specified purchase.
     */
    public function show(string $id)
    {
        $purchase = Purchase::findOrFail($id);        
        $supplier = Supplier::find($purchase->supplier_id);       
           
        $details = DB::table('purchase_details as d')
            ->join('products as p', 'p.id', '=', 'd.product_id')
            ->where('d.purchase_id', $id)
            ->select('p.id', 'p.name', 'd.qty', 'd.price', 'd.discount', 'd.vat')
            ->get();

        return view("pages.purchase.purchase.show", [
            "purchase" => $purchase, 
            "details" => $details, 
            "supplier" => $supplier
        ]);

//         $purchase = Purchase::with(['supplier', 'details.product'])->findOrFail($id);
// return view("pages.purchase.purchase.show", compact('purchase'));
    }

    /**
     * Show the form for editing (Optional).
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage (Delete Confirmation).
     */
    public function delete(string $id)
    {
        $purchase = Purchase::findOrFail($id);        
        $supplier = Supplier::find($purchase->supplier_id);       
        
        $details = DB::table('purchase_details as d')
            ->join('products as p', 'p.id', '=', 'd.product_id')
            ->where('d.purchase_id', $id)
            ->select('p.id', 'p.name', 'd.qty', 'd.price', 'd.discount', 'd.vat')
            ->get();

        return view("pages.purchase.purchase.delete", [
            "purchase" => $purchase, 
            "details" => $details, 
            "supplier" => $supplier
        ]);
    }

    /**
     * Permanently remove the purchase and its details.
     */
    public function destroy(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                // Delete child details first
                PurchaseDetail::where('purchase_id', $id)->delete();
                
                // Delete parent purchase
                $purchase = Purchase::findOrFail($id);
                $purchase->delete();
            });

            return redirect("purchases")->with('success', 'Purchase deleted successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Delete failed: ' . $e->getMessage());
        }
    }
}