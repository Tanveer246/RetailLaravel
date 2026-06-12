@extends("layouts.master")

@section("page")
@php
    use App\Models\Company;
    $company = Company::find(4);
@endphp

<div class="card mb-3">
    <div class="card-body">
        <div class="row justify-content-between align-items-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">Purchase Order #{{$purchase->id}}</h5>
            </div>
            <div class="col-md-auto">
                <button class="btn btn-falcon-default btn-sm me-1" onclick="window.print()">
                    <span class="fas fa-print me-1"></span>Print Invoice
                </button>
                <a href="{{url('purchases')}}" class="btn btn-falcon-default btn-sm me-1">
                    <span class="fas fa-arrow-left me-1"></span>Back to List
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="row align-items-center text-center mb-3">
            <div class="col-sm-6 text-sm-start">
             <img src="{{asset('assets/img/logos/gadget.png')}}" alt="invoice" width="180">
            </div>
            <div class="col text-sm-end mt-3 mt-sm-0">
                <h2 class="mb-3 text-uppercase text-primary">Purchase Invoice</h2>
                <h5>{{$company->name}}</h5>
                <p class="fs--1 mb-0">{{$company->street_address}}<br>Website: {{$company->website}}</p>
            </div>
            <div class="col-12">
                <hr>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col">
                <h6 class="text-500 text-uppercase">Supplier Information</h6>
                <h5>{{$purchase->supplier->name ?? 'N/A'}}</h5>
                <p class="fs--1">
                    {{$purchase->supplier->address ?? 'Address not available'}}<br>
                    Email: {{$purchase->supplier->email ?? 'N/A'}}<br>
                    Contact: {{$purchase->supplier->mobile ?? 'N/A'}}
                </p>
            </div>
            <div class="col-sm-auto ms-auto">
                <div class="table-responsive">
                    <table class="table table-sm table-borderless fs--1">
                        <tbody>
                            <tr>
                                <th class="text-sm-end">Purchase Date:</th>
                                <td>{{date('d-m-Y', strtotime($purchase->purchase_date))}}</td>
                            </tr>
                            <tr>
                                <th class="text-sm-end">Delivery Date:</th>
                                <td>{{$purchase->delivery_date ? date('d-m-Y', strtotime($purchase->delivery_date)) : 'N/A'}}</td>
                            </tr>
                            <tr>
                                <th class="text-sm-end">Status:</th>
                                <td>
                                    @php
                                        $due = $purchase->purchase_total - $purchase->paid_amount;
                                    @endphp
                                    @if($due <= 0)
                                        <span class="badge badge-soft-success">Fully Paid</span>
                                    @elseif($purchase->paid_amount > 0)
                                        <span class="badge badge-soft-warning">Partial</span>
                                    @else
                                        <span class="badge badge-soft-danger">Due</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="table-responsive scrollbar mt-4 fs--1">
            <table class="table table-striped border-bottom">
                <thead class="light">
                    <tr class="bg-primary text-white dark__bg-1000">
                        <th class="border-0">Product</th>
                        <th class="border-0 text-center">Quantity</th>
                        <th class="border-0 text-end">Cost Price</th>
                        <th class="border-0 text-end">Discount</th>
                        <th class="border-0 text-end">Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $subtotal = 0; @endphp
                    @foreach(($purchase->details ?? []) as $item)
                        @php 
                            $line_total = ($item->qty * $item->price) - $item->discount;
                            $subtotal += $line_total;
                        @endphp
                        <tr>
                            <td class="align-middle">
                                <h6 class="mb-0 text-nowrap">{{ $item->product->name ?? 'Unknown Product' }}</h6>
                            </td>
                            <td class="align-middle text-center">{{ $item->qty }}</td>
                            <td class="align-middle text-end">{{ number_format($item->price, 2) }}</td>
                            <td class="align-middle text-end">{{ number_format($item->discount, 2) }}</td>
                            <td class="align-middle text-end">{{ number_format($line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end">
            <div class="col-auto">
                <table class="table table-sm table-borderless fs--1 text-end">
                    <tbody>
                        <tr>
                            <th class="text-900">Subtotal:</th>
                            <td class="fw-semi-bold">{{number_format($subtotal, 2)}}</td>
                        </tr>
                        <tr>
                            <th class="text-900">Overall Discount:</th>
                            <td class="fw-semi-bold">{{number_format($purchase->discount, 2)}}</td>
                        </tr>
                        <tr>
                            <th class="text-900">VAT (5%):</th>
                            <td class="fw-semi-bold">{{number_format($purchase->vat, 2)}}</td>
                        </tr>
                        <tr class="border-top">
                            <th class="text-900">Grand Total:</th>
                            <td class="fw-semi-bold text-primary fs-0">{{number_format($purchase->purchase_total, 2)}}</td>
                        </tr>
                        <tr>
                            <th class="text-900">Paid Amount:</th>
                            <td class="fw-semi-bold text-success">{{number_format($purchase->paid_amount, 2)}}</td>
                        </tr>
                        @if($due > 0)
                        <tr class="border-top text-danger">
                            <th class="text-danger">Balance Due:</th>
                            <td class="fw-bold">{{number_format($due, 2)}}</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="card-footer bg-light">
        <p class="fs--1 mb-0"><strong>Remark: </strong>{{$purchase->remark ?? 'Standard Purchase Order'}}</p>
        <p class="fs--1 mb-0"><strong>Shipping Address: </strong>{{$purchase->shipping_address ?? 'N/A'}}</p>
    </div>
</div>
@endsection