@extends("layouts.master")

@section("page")
@php
    use App\Models\Company;
    $company = Company::find(4);
    
    // Calculate Due Logic
    $orderTotal = $receipt->order->order_total ?? 0;
    $amountPaid = $receipt->receipt_total ?? 0;
    $dueAmount = $orderTotal - $amountPaid;
@endphp

<div class="card mb-3 d-print-none">
    <div class="card-body">
        <div class="row justify-content-between align-items-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">Money Receipt #{{$receipt->id}}</h5>
            </div>
            <div class="col-md-auto">
                <button class="btn btn-falcon-default btn-sm me-1" onclick="window.print()">
                    <span class="fas fa-print me-1"></span>Print Receipt
                </button>
                <a href="{{ route('mr.index') }}" class="btn btn-falcon-default btn-sm me-1">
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
                <h2 class="mb-3 text-uppercase text-primary">Money Receipt</h2>
                <h5>{{$company->name ?? 'Your Company Name'}}</h5>
                <p class="fs--1 mb-0">{{$company->street_address ?? 'Address Line'}}<br>Website: {{$company->website ?? 'www.company.com'}}</p>
            </div>
            <div class="col-12">
                <hr>
            </div>
        </div>

        <div class="row align-items-center">    
            <div class="col">
                <h6 class="text-500 text-uppercase">Received From:</h6>
                <h5>{{ $receipt->customer->name ?? 'N/A' }}</h5>
                <p class="fs--1">
                    Contact: {{ $receipt->customer->mobile ?? 'N/A' }}<br>
                    Address: {{ $receipt->customer->address ?? 'N/A' }}
                </p>
            </div>
            <div class="col-sm-auto ms-auto">
                <div class="table-responsive">
                    <table class="table table-sm table-borderless fs--1">
                        <tbody>
                            <tr>
                                <th class="text-sm-end">Receipt Date:</th>
                                <td>{{ date('d-m-Y', strtotime($receipt->created_at)) }}</td>
                            </tr>
                            <tr>
                                <th class="text-sm-end">Reference Order:</th>
                                <td>{{ $receipt->order_id ? '#' . $receipt->order_id : 'General Payment' }}</td>
                            </tr>
                            <tr>
                                <th class="text-sm-end">Status:</th>
                                <td>
                                    <span class="badge badge-soft-success">Paid / Confirmed</span>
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
                    <tr class="bg-primary text-white">
                        <th class="border-0">Product</th>
                        <th class="border-0 text-center">Quantity</th>
                        <th class="border-0 text-end">Rate</th>
                        <th class="border-0 text-end">Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @if($receipt->order && $receipt->order->details)
                        @foreach($receipt->order->details as $item)
                            <tr>
                                <td class="align-middle">
                                    <h6 class="mb-0 text-nowrap">{{ $item->product->name ?? 'Unknown Product' }}</h6>
                                    <p class="mb-0 text-500 small">{{ $item->product->sku ?? '' }}</p>
                                </td>
                                <td class="align-middle text-center">{{ $item->qty }}</td>
                                <td class="align-middle text-end">{{ number_format($item->price, 2) }}</td>
                                <td class="align-middle text-end">{{ number_format($item->qty * $item->price, 2) }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">General payment for Order #{{ $receipt->order_id }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end mt-3">
            <div class="col-auto">
                <table class="table table-sm table-borderless fs--1 text-end">
                    <tbody>
                        <tr>
                            <th class="text-900">Order Total:</th>
                            <td class="fw-semi-bold">{{ number_format($orderTotal, 2) }} TK</td>
                        </tr>
                        @if($receipt->vat > 0)
                        <tr>
                            <th class="text-900">VAT (Inc.):</th>
                            <td class="fw-semi-bold">{{ number_format($receipt->vat, 2) }}</td>
                        </tr>
                        @endif
                        @if($receipt->discount > 0)
                        <tr>
                            <th class="text-900">Discount:</th>
                            <td class="fw-semi-bold">(-) {{ number_format($receipt->discount, 2) }}</td>
                        </tr>
                        @endif
                        <tr class="border-top">
                            <th class="text-success fs-0">Total Received:</th>
                            <td class="fw-bold text-success fs-0">{{ number_format($amountPaid, 2) }} TK</td>
                        </tr>
                        @if($dueAmount > 0)
                        <tr>
                            <th class="text-danger fs-0">Total Due:</th>
                            <td class="fw-bold text-danger fs-0">{{ number_format($dueAmount, 2) }} TK</td>
                        </tr>
                        @else
                        <tr>
                            <th class="text-success">Payment Status:</th>
                            <td class="fw-bold text-success text-uppercase">Fully Paid</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 mb-5">
            <p class="fs--1 mb-0 text-uppercase text-500 fw-bold">Amount in words (Received):</p>
            <p class="fs--1 font-italic text-capitalize">{{ number_format($amountPaid, 2) }} Taka Only.</p>
        </div>

        <div class="row mt-5 pt-4">
            <div class="col-6 text-center">
                <div style="border-top: 1px solid #ccc; width: 180px; margin: 0 auto;"></div>
                <p class="fs--1 text-600">Customer Signature</p>
            </div>
            <div class="col-6 text-center">
                <div style="border-top: 1px solid #ccc; width: 180px; margin: 0 auto;"></div>
                <p class="fs--1 text-600">Authorized Signature</p>
            </div>
        </div>
    </div>
    
    <div class="card-footer bg-light d-print-none">
        <p class="fs--1 mb-0"><strong>Note: </strong>This receipt records the payment of {{ number_format($amountPaid, 2) }} TK against Order #{{ $receipt->order_id }}.</p>
    </div>
</div>

<style>
@media print {
    .d-print-none { display: none !important; }
    .card { border: none !important; box-shadow: none !important; }
    body { background-color: #fff !important; }
    .main { padding: 0 !important; }
}
</style>
@endsection