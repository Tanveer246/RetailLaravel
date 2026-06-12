@extends("layouts.master")
@section("page")

<div class="card mb-3">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Money Receipts</h5>
        <a class="btn btn-primary btn-sm" href="{{url('sales/orders/create')}}">
            <i class="fas fa-plus"></i> New Sale & Receipt
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive scrollbar">
            <table class="table table-sm table-striped fs--1 mb-0">
                <thead class="bg-200 text-900">
                    <tr>
                        <th>Receipt ID</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Order #</th>
                        <th class="text-end">Amount Paid</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($receipts as $receipt)
                    <tr>
                        <td><strong>#MR-{{$receipt->id}}</strong></td>
                        <td>{{date('d M, Y', strtotime($receipt->created_at))}}</td>
                        <td>{{$receipt->customer->name ?? 'N/A'}}</td>
                        <td><span class="badge badge-soft-info">Order #{{$receipt->order_id}}</span></td>
                        <td class="text-end fw-bold text-success">
                            {{number_format($receipt->receipt_total, 2)}}
                        </td>
                        <td class="text-center align-middle">
    <div class="d-flex align-items-center justify-content-center">
        <a href="{{ url("mr/$receipt->id") }}" 
           class="btn btn-falcon-default btn-sm me-2" 
           data-bs-toggle="tooltip" 
           title="View Receipt">
            <span class="fas fa-eye text-primary"></span>
        </a>

        <form action="{{ url("mr/$receipt->id") }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    class="btn btn-falcon-default btn-sm" 
                    data-bs-toggle="tooltip" 
                    title="Revert Payment" 
                    onclick="return confirm('Are you sure you want to delete this receipt and revert the order balance?')">
                <span class="fas fa-trash-alt text-danger"></span>
            </button>
        </form>
    </div>
</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer border-top text-end">
        <h6>Total Collected: <span class="text-success">TK. {{number_format($receipts->sum('receipt_total'), 2)}}</span></h6>
    </div>
</div>

@endsection