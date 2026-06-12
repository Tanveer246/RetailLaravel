@extends("layouts.master")
@section('page')
<a class='btn btn-success mb-2' href="{{route('products.index')}}">Manage</a>
<x-card title="Delete Product">

<table class='table table-striped text-nowrap'>
<tbody>
<tr><th>Id</th><td>{{$product->id}}</td></tr>
<tr><th>Photo</th><td><img src="{{asset('img/products/'.$product->photo)}}" width="100" /></td></tr>
<tr><th>Name</th><td>{{$product->name}}</td></tr>
<tr><th>Regular Price</th><td>{{$product->regular_price}}</td></tr>
<tr><th>Offer Price</th><td>{{$product->offer_price}}</td></tr>
<tr><th>Description</th><td>{{$product->description}}</td></tr>
<tr><th>Barcode</th><td>{{$product->barcode}}</td></tr>
<tr><th>Category ID</th><td>{{$product->product_category_id}}</td></tr>
</tbody>
</table>

<form action="{{route('products.destroy',$product->id)}}" method="POST">
@csrf
@method("DELETE")
<div class="alert alert-warning">
<strong>Warning!</strong> Are you sure you want to delete this product? This action cannot be undone.
</div>
<button type="submit" class="btn btn-danger">Confirm Delete</button>
<a href="{{route('products.index')}}" class="btn btn-secondary">Cancel</a>
</form>

</x-card>
@endsection