<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sales\Order;
use App\Models\Sales\OrderDetail;
use App\Models\Customer\Customer;
use App\Models\Inventory\Product;
use Illuminate\Support\Facades\DB;

class SalesOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = DB::table('orders as i')
        ->join('customers as c', 'c.id', '=', 'i.customer_id')
        ->select('i.id', 'i.created_at','i.order_total','i.shipping_address','c.name as customer')
        ->latest()->get();

       

        //$invoices=Invoice::all();
        return view("pages.sales.order.index",["orders"=>$orders]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers=Customer::all();
        $products=Product::all();       

        return view("pages.sales.order.create",["customers"=>$customers,"products"=>$products]);
 
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $order=Order::find($id);        
        $customer=Customer::find($order->customer_id);       
        // $details = DB::table('invoices as i')
        // ->join('invoice_details as d', 'i.id', '=', 'd.invoice_id')
        // ->join('products as p','p.id','=','d.product_id')
        // ->where('i.id',$id)
        // ->select('p.id', 'p.name','d.qty','d.price','d.discount','d.vat')
        // ->get();
           
        $details = DB::table('order_details as d')
        ->join('products as p','p.id','=','d.product_id')
        ->where('d.order_id',$id)
        ->select('p.id', 'p.name','d.qty','d.price','d.discount','d.vat')
        ->get();

        return view("pages.sales.order.show",["order"=>$order,"details"=>$details,"customer"=>$customer]);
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
    public function delete(string $id){
       
        $order=Order::find($id);        
        $customer=Customer::find($order->customer_id);       
        $details = DB::table('orders as i')
        ->join('order_details as d', 'i.id', '=', 'd.order_id')
        ->join('products as p','p.id','=','d.product_id')
        ->where('i.id',$id)
        ->select('p.id', 'p.name','d.qty','d.price','d.discount','d.vat')
        ->get();

        return view("pages.sales.order.delete",["order"=>$order,"details"=>$details,"customer"=>$customer]);
    }

    public function destroy(string $id)
    {
         $order=Order::find($id);
         $order->delete();         
         OrderDetail::where('order_id',$id)->delete();

         return redirect("sales/orders");
      
    }
}
