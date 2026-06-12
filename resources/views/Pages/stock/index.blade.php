@extends("layouts.master")

@section("page")

<x-card title="Stocks">
<table class="table">
    <thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>QTY</th>
</tr>
</thead>
<tbody>
    @foreach($stocks as $stock)
<tr>
    <td>{{ $stock->product_id }}</td>
    <td>{{ $stock->product_name }}</td>
    <td>{{ $stock->total_qty }}</td>
</tr>
@endforeach
</tbody>
    
    </table>
</x-card>
@endsection