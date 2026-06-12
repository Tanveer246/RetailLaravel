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
                <h5 class="mb-2 mb-md-0">Purchase Return #{{$return->id}}</h5>
            </div>
            <div class="col-md-auto">
                <button class="btn btn-falcon-default btn-sm me-1" onclick="window.print()">
                    <span class="fas fa-print me-1"></span>Print Return
                </button>
                <a href="{{url('purchase-returns')}}" class="btn btn-falcon-default btn-sm me-1">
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
                <h2 class="mb-3 text-uppercase text-danger">Return Invoice</h2>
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
                <h5>{{$supplier->name ?? 'N/A'}}</h5>
                <p class="fs--1">
                   
                    Email: {{$supplier->email ?? 'N/A'}}<br>
                    Contact: {{$supplier->mobile ?? 'N/A'}}
                </p>
            </div>
            <div class="col-sm-auto ms-auto">
                <div class="table-responsive">
                    <table class="table table-sm table-borderless fs--1">
                        <tbody>
                            <tr>
                                <th class="text-sm-end">Return Date:</th>
                                <td>{{date('d-m-Y', strtotime($return->return_date))}}</td>
                            </tr>
                            <tr>
                                <th class="text-sm-end">Reference Purchase:</th>
                                <td>{{$return->purchase_id ? '#' . $return->purchase_id : 'General Return'}}</td>
                            </tr>
                            <tr>
                                <th class="text-sm-end">Status:</th>
                                <td>
                                    <span class="badge badge-soft-danger">Processed</span>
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
                    <tr class="bg-danger text-white dark__bg-1000">
                        <th class="border-0">Product</th>
                        <th class="border-0 text-center">Returned Quantity</th>
                        <th class="border-0 text-end">Rate</th>
                        <th class="border-0 text-end">Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grand_total = 0; @endphp
                    @foreach($details as $item)
                        @php 
                            $line_total = $item->qty * $item->price;
                            $grand_total += $line_total;
                        @endphp
                        <tr>
                            <td class="align-middle">
                                <h6 class="mb-0 text-nowrap">{{ $item->product_name }}</h6>
                            </td>
                            <td class="align-middle text-center">{{ $item->qty }}</td>
                            <td class="align-middle text-end">{{ number_format($item->price, 2) }}</td>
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
                        <tr class="border-top">
                            <th class="text-900">Total Return Value:</th>
                            <td class="fw-bold text-danger fs-0">{{number_format($grand_total, 2)}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="card-footer bg-light">
        <p class="fs--1 mb-0"><strong>Return Reason / Remark: </strong>{{$return->remark ?? 'No reason provided.'}}</p>
    </div>
</div>
@endsection