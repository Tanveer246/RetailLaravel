<?php

namespace App\Http\Controllers\PurchaseReturn;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PurchaseReturn\PurchaseReturn;
use App\Models\PurchaseReturn\PurchaseReturnItem;
use App\Models\Purchase\Supplier;
use App\Models\Inventory\Product;
use App\Models\Purchase\Purchase;
use Illuminate\Support\Facades\DB;

class PurchaseReturnController extends Controller
{
    /**
     * Display a listing of purchase returns.
     */
    public function index()
    {
        $returns = DB::table('purchase_returns as pr')
            ->join('suppliers as s', 's.id', '=', 'pr.supplier_id')
            ->select(
                'pr.id', 
                'pr.purchase_id',
                'pr.return_date', 
                'pr.remark', 
                's.name as supplier'
            )
            ->orderBy('pr.id', 'desc')
            ->get();

        return view("pages.purchasereturn.index", ["returns" => $returns]);
    }

    /**
     * Show the form for creating a new purchase return.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();
        $purchases = Purchase::select('id', 'purchase_date')->get();

        return view("pages.purchasereturn.create", [
            "suppliers" => $suppliers, 
            "products" => $products,
            "purchases" => $purchases
        ]);
    }

    /**
     * Store a newly created purchase return in storage.
     */
    public function store(Request $request)
    {
        // Logic for saving via API Controller as requested
    }

    /**
     * Display the specified purchase return.
     */
   public function show(string $id)
    {
        $return = PurchaseReturn::findOrFail($id);        
        $supplier = Supplier::find($return->supplier_id);       
            
        $details = DB::table('purchase_return_items as pri')
            ->join('products as p', 'p.id', '=', 'pri.product_id')
            ->where('pri.purchase_return_id', $id)
            ->select(
                'pri.id',
                'p.name as product_name', 
                'pri.product_id', 
                'pri.qty', 
                'pri.price'
            )
            ->get();

        return view("pages.purchasereturn.show", [
            "return" => $return, 
            "details" => $details, 
            "supplier" => $supplier
        ]);
    }

    /**
     * Show the form for editing.
     */
    public function edit(string $id)
    {
        // Logic for editing via API Controller as requested
    }

    /**
     * Remove the specified resource from storage (Delete Confirmation).
     */
    public function delete(string $id)
    {
        $return = PurchaseReturn::findOrFail($id);        
        $supplier = Supplier::find($return->supplier_id);       
        
        $details = DB::table('purchase_return_items as pri')
            ->join('products as p', 'p.id', '=', 'pri.product_id')
            ->where('pri.purchase_return_id', $id)
            ->select(
                'pri.id',
                'p.name as product_name', 
                'pri.product_id', 
                'pri.qty', 
                'pri.price'
            )
            ->get();

        return view("pages.purchase.return.delete", [
            "return" => $return, 
            "details" => $details, 
            "supplier" => $supplier
        ]);
    }

    /**
     * Permanently remove the purchase return and its items.
     */
    public function destroy(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                // Delete child items first
                PurchaseReturnItem::where('purchase_return_id', $id)->delete();
                
                // Delete parent return
                $return = PurchaseReturn::findOrFail($id);
                $return->delete();
            });

            return redirect("purchase-returns")->with('success', 'Purchase Return deleted successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Delete failed: ' . $e->getMessage());
        }
    }
}