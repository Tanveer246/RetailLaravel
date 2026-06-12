@extends("layouts.master")

@section("page")
<a class='btn btn-primary mb-2' href="{{route('products.create')}}">Create</a>
<x-card title="Products">

<table class="table">
<thead>
<tr>
<th>ID</th>
<th>Photo</th>
<th>Name</th>
<th>Regular Price</th>
<th>Offer Price</th>
<th>Action</th>
</tr>
</thead>
<tbody>
@foreach($products as $product)
<tr>
<td>{{$product->id}}</td>
<td><img src="{{asset('img/products/'.$product->photo)}}" width="50" /></td>
<td>{{$product->name}}</td>
<td>{{$product->regular_price}}</td>
<td>{{$product->offer_price}}</td>
<td>
<x-action view="products/{{$product->id}}" edit="products/{{$product->id}}/edit" delete="products/{{$product->id}}/delete"></x-action>
</td>
</tr>
@endforeach
</tbody>
<tfoot>
<tr>
<td colspan="6">

{{ $products->links('pagination::bootstrap-5') }}

</td>
</tr>
</tfoot>
</table>

</x-card>

@endsection