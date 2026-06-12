<?php

namespace App\Http\Controllers\Api\PurchaseReturn;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Models
use App\Models\PurchaseReturn\PurchaseReturn;
use App\Models\PurchaseReturn\PurchaseReturnItem;
use App\Models\Stock\Stock;

class PurchaseReturnController extends Controller
{
    /**
     * Display a listing of purchase returns.
     */
    public function index()
    {
        $results = DB::table('purchase_returns as pr')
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

        return response()->json(["purchasereturns" => $results]);
    }

    /**
     * Store a newly created purchase return and update stock.
     */
    public function store(Request $request)
    {
        // Validation: Ensure items exist in request
        if (!$request->has('items') || empty($request->items)) {
            return response()->json(["error" => "No items found in request"], 400);
        }

        try {
            return DB::transaction(function () use ($request) {
                // 1. Save Main Purchase Return (Header)
                $return = new PurchaseReturn();
                $return->purchase_id   = $request->purchase_id ?? 0;
                $return->supplier_id   = $request->supplier_id;
                $return->return_date   = $request->return_date ?? date("Y-m-d");
                $return->warehouse_id  = $request->warehouse_id ?? 1;
                $return->remark        = $request->remark;
                $return->status_id     = 1; // Default Status
                $return->created_at    = date("Y-m-d H:i:s");
                $return->save();

                $items = $request->items;

                foreach ($items as $item) {
                    // 2. Save Purchase Return Items (Details)
                    $returnItem = new PurchaseReturnItem();
                    $returnItem->purchase_return_id = $return->id;
                    $returnItem->product_id         = $item['product_id'];
                    $returnItem->qty                = $item['qty'];
                    $returnItem->price              = $item['price'];
                    $returnItem->save();

                    // 3. Update Stock (Negative Qty for Return)
                    $stock = new Stock();
                    $stock->product_id          = $item['product_id'];
                    $stock->qty                 = -abs($item['qty']); // Items leaving warehouse
                    $stock->warehouse_id        = $return->warehouse_id;
                    $stock->transaction_type_id = 5; // Transaction Type 5 = Purchase Return
                    $stock->remark              = "Purchase Return #" . $return->id;
                    $stock->save();
                }

                return response()->json([
                    "status" => "saved",
                    "purchase_return_id" => $return->id,
                    "success" => 1
                ]);
            });

        } catch (\Exception $e) {
            return response()->json([
                "error" => "Failed to save purchase return",
                "message" => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the purchase return and its items.
     */
    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                // Delete child items first
                PurchaseReturnItem::where('purchase_return_id', $id)->delete();
                
                // Delete parent return record
                PurchaseReturn::findOrFail($id)->delete();
                
                // Delete associated stock records
                Stock::where('remark', 'LIKE', "Purchase Return #$id")->delete();
            });

            return response()->json(["message" => "Successfully Deleted", "success" => 1]);
        } catch (\Exception $e) {
            return response()->json(["error" => $e->getMessage()], 500);
        }
    }
}