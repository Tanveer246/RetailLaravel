<?php
use App\Models\Company;
$company=Company::find(4);
?>
@extends("layouts.master")
@section("page")
<style>
    .order-box {
  background: #fff;
  max-width: 800px;
  margin: auto;
  padding: 30px;
  border: 1px solid #ccc;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h1 {
  text-align: center;
  margin-bottom: 20px;
}

.company-details {
  display: flex;
  justify-content: space-between;
  margin-bottom: 30px;
}

.order-info {
  margin-bottom: 20px;
}


.total {
  text-align: right;
  margin-bottom: 20px;
}

.notes {
  font-size: 0.9em;
  color: #555;
}
</style>

<div class="order-box">
    <h1>ORDER</h1>
    <div class="company-details">
      <div>
        <strong>From:</strong><br>
        {{$company->name}}<br>
        Panthapath<br>
        Dhaka 1207<br>
        website: Gadgetgravity.com
      </div>
      <div>
        <strong>To:</strong><br>
         {{$customer->name}}<br>
         Mob: {{$customer->mobile}}<br>
         Email:{{$customer->email}}<br>
         Address:{{$customer->address}}<br>
      </div>
    </div>

    <div class="order-info">
      <p><strong>Order #: </strong>{{$order->id}}</p>
      <p><strong>Date: </strong>{{date("M d, Y",strtotime($order->created_at))}}</p>
      
    </div>

    <table class="table table-striped">
      <thead class="table-info">
        <tr>
          <th>#</th>
          <th>Description</th>
          <th>Qty</th>
          <th>Unit Price</th>
          <th>Total</th>
        </tr>      
      </thead>
      <tbody id="cart">      
      @foreach($details as $detail)
        <tr>
          <th>{{$detail->id}}</th>
          <th>{{$detail->name}}</th>
          <th>{{$detail->qty}}</th>
          <th>{{$detail->price}}</th>
          <th>{{$detail->qty*$detail->price}}</th>
        </tr>
        @endforeach
      </tbody>
    </table>

    <div class="total">
      <p><strong>Subtotal:</strong><span id="subtotal"> {{$order->invoice_total}}</span></p>
      <p><strong>Tax (5%):</strong> {{$order->vat}}</p>
      <p><strong>Total:</strong> {{$order->order_total}}</p>
    </div>
    <div>
    <form action="{{url("sales/orders/$order->id")}}" method="post">
       @csrf
       @method("DELETE")
       <input class="btn btn-danger" type="submit" value="Delete" />
    </form>
   </div>
    <div class="notes">
      <p><strong>Note:</strong> Thank you for your business. Please make the payment by the due date.</p>
    </div>
  </div>
@endsection