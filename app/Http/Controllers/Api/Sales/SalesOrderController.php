<?php

namespace App\Http\Controllers\Api\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Sales\Order;
use App\Models\Sales\OrderDetail;
use App\Models\Stock\Stock;
use App\Models\Accounts\MoneyReceipt; // Make sure to import this at the top


class SalesOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $results = DB::table('orders as o')
        ->join('customers as c', 'c.id', '=', 'o.customer_id')
        ->select('o.id', 'o.order_date','o.order_total','o.shipping_address','c.name as customer')
        ->get();

      return json_encode(["orders"=> $results]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $order=new Order();
          $order->customer_id=$request->customer_id;
          $order->order_date=date("Y-m-d");
          $order->delivery_date=date("Y-m-d");
          $order->shipping_address=$request->shipping_address;
          $order->order_total=$request->order_total;
          $order->paid_amount=$request->paid_amount;
          $order->remark=$request->remark;
          $order->status_id=1;
          $order->discount=0;
          $order->vat=0;
          $order->save();

           $items=$request->items;

          foreach($items as $item){
            $details=new OrderDetail();
            $details->order_id=$order->id;
            $details->product_id=$item["product_id"];
            $details->qty=$item["qty"];
            $details->price=$item["price"];
            // $details->uom_id=$item["uom_id"];
            $details->vat=$item["vat"];
            $details->discount=$item["discount"];
            $details->save();

          $stock=new Stock();
            $stock->product_id=$item["product_id"];
            $stock->transaction_type_id=1;
            $stock->qty=-$item["qty"];       
            $stock->remark="Sales";  
            $stock->warehouse_id=1;  
            //$stock->timestamps = false;
            $stock->save();

          }

          // 3. AUTO-GENERATE MONEY RECEIPT
$receipt = new MoneyReceipt();
$receipt->customer_id   = $order->customer_id;
$receipt->order_id      = $order->id;
$receipt->receipt_total = $order->paid_amount ?? 0;
$receipt->discount      = $order->discount ?? 0;
$receipt->vat           = $order->vat ?? 0;
$receipt->remark        = 'Auto-generated from Sale #' . $order->id;

// Force a date if the database column is NOT NULL
// $receipt->created_at    = date("Y-m-d H:i:s"); 
$receipt->save();
            
       

          $data=[ "order"=>$order,          
              "success"=>1
          ];

         return response()->json($data);

        //return json_encode(["success"=>"ok"]);
    }

// public function store(Request $request)
// {
//     try {

//         DB::beginTransaction();

//         // 1. ORDER
//         $order = new Order();
//         $order->customer_id = $request->customer_id;
//         $order->order_date = date("Y-m-d");
//         $order->delivery_date = date("Y-m-d");
//         $order->shipping_address = $request->shipping_address;
//         $order->order_total = $request->order_total;
//         $order->paid_amount = $request->paid_amount ?? 0;
//         $order->remark = $request->remark;
//         $order->status_id = 1;
//         $order->discount = 0;
//         $order->vat = 0;
//         $order->save();

//         // 2. DETAILS + STOCK
//         foreach ($request->items as $item) {

//             $details = new OrderDetail();
//             $details->order_id = $order->id;
//             $details->product_id = $item["product_id"];
//             $details->qty = $item["qty"];
//             $details->price = $item["price"];
//             $details->vat = $item["vat"] ?? 0;
//             $details->discount = $item["discount"] ?? 0;
//             $details->save();

//             $stock = new Stock();
//             $stock->product_id = $item["product_id"];
//             $stock->transaction_type_id = 1;
//             $stock->qty = -abs($item["qty"]);
//             $stock->remark = "Sales";
//             $stock->warehouse_id = 1;
//             $stock->save();
//         }

//         // 3. MONEY RECEIPT (ALWAYS CREATE FOR DEBUG)
//         $receipt = new MoneyReceipt();
//         $receipt->customer_id   = $order->customer_id;
//         $receipt->order_id      = $order->id;
//         $receipt->receipt_total = $order->paid_amount ?? 0;
//         $receipt->discount      = $order->discount ?? 0;
//         $receipt->vat           = $order->vat ?? 0;
//         $receipt->remark        = 'Auto Sale #' . $order->id;
//         $receipt->created_at    = now();

//         $receipt->save();

//         DB::commit();

//         return response()->json([
//             "success" => 1,
//             "order" => $order
//         ]);

//     } catch (\Exception $e) {

//         DB::rollBack();

//         return response()->json([
//             "success" => 0,
//             "error" => $e->getMessage()
//         ]);
//     }
// }



    


    




// public function store(Request $request)
// {
//     return DB::transaction(function () use ($request) {

//         $order = new Order();
//         $order->customer_id = $request->customer_id;
//         $order->order_date = $request->order_date ?? date("Y-m-d");
//         $order->delivery_date = $request->delivery_date ?? date("Y-m-d");
//         $order->shipping_address = $request->shipping_address;
//         $order->order_total = $request->order_total;
//         $order->paid_amount = $request->paid_amount ?? 0;
//         $order->remark = $request->remark;
//         $order->status_id = 1;
//         $order->discount = $request->discount ?? 0;
//         $order->vat = $request->vat ?? 0;
//         $order->save();

//         foreach ($request->items as $item) {

//             // ORDER DETAILS
//             OrderDetail::create([
//                 'order_id' => $order->id,
//                 'product_id' => $item["product_id"],
//                 'qty' => $item["qty"],
//                 'price' => $item["price"],
//                 'vat' => $item["vat"] ?? 0,
//                 'discount' => $item["discount"] ?? 0,
//             ]);

//             // STOCK
//             Stock::create([
//                 'product_id' => $item["product_id"],
//                 'transaction_type_id' => 1,
//                 'qty' => -abs($item["qty"]),
//                 'remark' => "Sales Order #" . $order->id,
//                 'warehouse_id' => 1
//             ]);
//         }

//         // MONEY RECEIPT AUTO
//         if ($order->paid_amount > 0) {
//             MoneyReceipt::create([
//                 'customer_id' => $order->customer_id,
//                 'order_id' => $order->id,
//                 'receipt_total' => $order->paid_amount,
//                 'discount' => $order->discount,
//                 'vat' => $order->vat,
//                 'remark' => 'Auto-generated from Sale #' . $order->id,
//                 'created_at' => now()
//             ]);
//         }

//         return response()->json([
//             "success" => 1,
//             "order" => $order
//         ]);
//     });
// }

    /**
     * Display the specified resource.
     */
    public function show($id)
{
    // Eager load details and the product inside each detail
    $order = Order::with(['details.product', 'customer'])->findOrFail($id);

    return view("pages.Sales.Order.show", ["order" => $order]);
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
    // public function destroy(string $id)
    // {
    //      Order::find($id)->delete();
    //      OrderDetail::where('order_id', $id)->delete();
    //      return json_encode(["message"=>"Successfully Deleted"]);
 
    // } 

    public function destroy($id)
{
    try {
        DB::transaction(function () use ($id) {
            // 1. Delete Order Details first (Foreign Key safety)
            OrderDetail::where('order_id', $id)->delete();

            // 2. Delete the main Order
            Order::findOrFail($id)->delete();
            
            // Note: If you want to reverse Stock when deleting, 
            // you would add Stock deletion logic here too.
        });

        // Check if request expects JSON (API) or is a web redirect
        if (request()->expectsJson()) {
            return response()->json(["message" => "Successfully Deleted", "success" => 1]);
        }

        return redirect()->back()->with('success', 'Order deleted successfully');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
    }
}
}
