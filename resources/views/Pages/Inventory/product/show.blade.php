@extends("layouts.master")
@section('page')
<a class='btn btn-success mb-2' href="{{route('products.index')}}">Manage</a>
<x-card title="View Product">

<table class='table table-striped text-nowrap'>
<tbody>
<tr><th>Id</th><td>{{$product->id}}</td></tr>
<tr><th>Photo</th><td><img src="{{asset('img/products/'.$product->photo)}}" width="100" /></td></tr>
<tr><th>Name</th><td>{{$product->name}}</td></tr>
<tr><th>Regular Price</th><td>{{$product->regular_price}}</td></tr>
<tr><th>Offer Price</th><td>{{$product->offer_price}}</td></tr>
<tr><th>Offer Discount</th><td>{{$product->offer_discount}}%</td></tr>
<tr><th>Description</th><td>{{$product->description}}</td></tr>
<tr><th>Barcode</th><td>{{$product->barcode}}</td></tr>
<tr><th>Weight</th><td>{{$product->weight}}</td></tr>
<tr><th>Star Rating</th><td>{{$product->star}}</td></tr>
<tr><th>Featured</th><td>{{$product->is_featured ? 'Yes' : 'No'}}</td></tr>
<tr><th>Brand</th><td>{{$product->is_brand ? 'Yes' : 'No'}}</td></tr>
<tr><th>Manufacturer ID</th><td>{{$product->manufacturer_id}}</td></tr>
<tr><th>Category ID</th><td>{{$product->product_category_id}}</td></tr>
<tr><th>Section ID</th><td>{{$product->product_section_id}}</td></tr>
<tr><th>UOM ID</th><td>{{$product->uom_id}}</td></tr>
<tr><th>Created At</th><td>{{$product->created_at}}</td></tr>
</tbody>
</table>

</x-card>
@endsection