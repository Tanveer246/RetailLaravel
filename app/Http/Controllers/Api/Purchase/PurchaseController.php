<?php

namespace App\Http\Controllers\Api\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Ensure these Models exist in your project
use App\Models\Purchase\Purchase;
use App\Models\Purchase\PurchaseDetail;
use App\Models\Stock\Stock;

class PurchaseController extends Controller
{
    /**
     * Display a listing of purchases.
     */
    public function index()
    {
        // Joining with suppliers to get the name (similar to your Core PHP showname)
        $results = DB::table('purchases as p')
            ->join('suppliers as s', 's.id', '=', 'p.supplier_id')
            ->select('p.id', 'p.purchase_date', 'p.purchase_total', 'p.paid_amount', 's.name as supplier')
            ->get();

        return response()->json(["purchases" => $results]);
    }

    /**
     * Store a newly created purchase and update stock.
     */
    public function store(Request $request)
    {
        // Validation: Ensure products exist in request
       if (!$request->has('items') || empty($request->items)) {
    return response()->json(["error" => "No items found in request"], 400);
}


        try {
            return DB::transaction(function () use ($request) {
                // 1. Save Main Purchase
                $purchase = new Purchase();
                $purchase->supplier_id      = $request->supplier_id;
                $purchase->purchase_date    = $request->purchase_date ?? date("Y-m-d");
                $purchase->delivery_date    = $request->delivery_date ?? date("Y-m-d");
                $purchase->shipping_address = $request->shipping_address;
                $purchase->purchase_total   = $request->purchase_total;
                $purchase->remark           = $request->remark;
                $purchase->status_id        = 1; // Default Status
                $purchase->paid_amount      = $request->paid_amount;
                $purchase->discount         = $request->discount ?? 0;
                $purchase->vat              = $request->vat ?? 0;
                $purchase->save();

                $products = $request->items;

                foreach ($products as $product) {
                    // 2. Save Purchase Details
                    $detail = new PurchaseDetail();
                    $detail->purchase_id = $purchase->id;
                    $detail->product_id  = $product['product_id'];
                    $detail->qty         = $product['qty'];
                    $detail->price       = $product['price'];
                    $detail->vat         = $product['vat'] ?? 0;
                    $detail->discount    = $product['discount'] ?? 0;
                    $detail->save();

                    // 3. Update Stock (Positive Qty for Purchase)
                    $stock = new Stock();
                    $stock->product_id          = $product['product_id'];
                    $stock->qty                 = $product['qty']; // Positive for purchase
                    $stock->warehouse_id = $request->warehouse_id ?? 1;
                    $stock->transaction_type_id = 4; // Transaction Type 4 = Purchase
                    $stock->remark              = "Purchase Order #" . $purchase->id;
                    $stock->save();
                }

                return response()->json([
                    "status" => "saved",
                    "purchase_id" => $purchase->id,
                    "success" => 1
                ]);
            });

        } catch (\Exception $e) {
            return response()->json([
                "error" => "Failed to save purchase",
                "message" => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the purchase and its details.
     */
    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                PurchaseDetail::where('purchase_id', $id)->delete();
                Purchase::findOrFail($id)->delete();
                // Optional: Delete associated stock records
                Stock::where('remark', 'LIKE', "Purchase Order #$id")->delete();
            });

            return response()->json(["message" => "Successfully Deleted", "success" => 1]);
        } catch (\Exception $e) {
            return response()->json(["error" => $e->getMessage()], 500);
        }
    }
}