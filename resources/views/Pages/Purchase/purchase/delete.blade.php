@extends("layouts.master")

@section("page")
@php
    use App\Models\Company;
    $company = Company::find(4);
@endphp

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
        color: #d9534f; /* Red color for Delete warning */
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

    .alert-danger-custom {
        background-color: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #f5c6cb;
    }
</style>

<div class="order-box">
    <div class="alert-danger-custom text-center">
        <strong>Warning!</strong> Are you sure you want to permanently delete this Purchase record? 
        <br>This will also remove associated stock entries.
    </div>

    <h1>DELETE PURCHASE ORDER</h1>

    <div class="company-details">
        <div>
            <strong>To (Company):</strong><br>
            {{$company->name}}<br>
            Panthapath<br>
            Dhaka 1207<br>
            Website: {{$company->website}}
        </div>
        <div>
            <strong>From (Supplier):</strong><br>
            {{$supplier->name}}<br>
            Mob: {{$supplier->mobile}}<br>
            Email: {{$supplier->email}}<br>
            Address: {{$supplier->address}}<br>
        </div>
    </div>

    <div class="order-info">
        <p><strong>Purchase ID: </strong>#{{$purchase->id}}</p>
        <p><strong>Date: </strong>{{date("M d, Y", strtotime($purchase->purchase_date))}}</p>
    </div>

    <table class="table table-striped">
        <thead class="table-danger">
            <tr>
                <th>#</th>
                <th>Product Description</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Cost Price</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($details as $detail)
            <tr>
                <td>{{$detail->id}}</td>
                <td>{{$detail->name}}</td>
                <td class="text-center">{{$detail->qty}}</td>
                <td class="text-end">{{number_format($detail->price, 2)}}</td>
                <td class="text-end">{{number_format($detail->qty * $detail->price, 2)}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        <p><strong>Discount:</strong> {{number_format($purchase->discount, 2)}}</p>
        <p><strong>VAT:</strong> {{number_format($purchase->vat, 2)}}</p>
        <p><strong>Grand Total:</strong> {{number_format($purchase->purchase_total, 2)}}</p>
        <p><strong>Paid Amount:</strong> <span class="text-success">{{number_format($purchase->paid_amount, 2)}}</span></p>
        <hr>
        <p class="text-danger"><strong>Due Amount:</strong> {{number_format($purchase->purchase_total - $purchase->paid_amount, 2)}}</p>
    </div>

    <div class="d-flex justify-content-between align-items-center">
        <a href="{{url('purchases')}}" class="btn btn-secondary">Cancel & Go Back</a>
        
        <form action="{{url("purchases/$purchase->id")}}" method="post">
            @csrf
            @method("DELETE")
            <button class="btn btn-danger" type="submit">
                <span class="fas fa-trash-alt me-1"></span> Confirm Permanent Delete
            </button>
        </form>
    </div>

    <div class="notes mt-4">
        <p><strong>Note:</strong> Deleting this purchase will decrease your current inventory stock for the items listed above.</p>
    </div>
</div>
@endsection