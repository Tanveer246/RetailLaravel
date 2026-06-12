@extends('layouts.master')
@section('page')
<a class='btn btn-primary mb-2' href="{{route('products.index')}}">Manage</a>
<x-card title="Edit Product">

<form action="{{route('products.update', $product->id)}}" method ="post" enctype="multipart/form-data">
@csrf
@method("PUT")

<div class="row mb-3">
<label for="name" class="col-sm-2 col-form-label">Name</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="name" value="{{$product->name}}" id="name" placeholder="Name">
</div>
</div>

<div class="row mb-3">
<label for="regular_price" class="col-sm-2 col-form-label">Regular Price</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="regular_price" value="{{$product->regular_price}}" id="regular_price" placeholder="Regular Price">
</div>
</div>

<div class="row mb-3">
<label for="offer_price" class="col-sm-2 col-form-label">Offer Price</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="offer_price" value="{{$product->offer_price}}" id="offer_price" placeholder="Offer Price">
</div>
</div>

<div class="row mb-3">
<label for="offer_discount" class="col-sm-2 col-form-label">Offer Discount</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="offer_discount" value="{{$product->offer_discount}}" id="offer_discount" placeholder="Offer Discount">
</div>
</div>

<div class="row mb-3">
<label for="description" class="col-sm-2 col-form-label">Description</label>
<div class="col-sm-10">
<textarea class="form-control" name="description" id="description" placeholder="Description">{{$product->description}}</textarea>
</div>
</div>

<div class="row mb-3">
<label for="barcode" class="col-sm-2 col-form-label">Barcode</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="barcode" value="{{$product->barcode}}" id="barcode" placeholder="Barcode">
</div>
</div>

<div class="row mb-3">
<label for="weight" class="col-sm-2 col-form-label">Weight</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="weight" value="{{$product->weight}}" id="weight" placeholder="Weight">
</div>
</div>

<div class="row mb-3">
<label for="star" class="col-sm-2 col-form-label">Star</label>
<div class="col-sm-10">
<input type="number" class="form-control" name="star" value="{{$product->star}}" id="star" placeholder="0-5">
</div>
</div>

{{-- Manufacturer --}}

<div class="row mb-3">
<label class="col-sm-2 col-form-label">Manufacturer</label>
<div class="col-sm-10">
<select name="manufacturer_id" class="form-control">
<option value="">Select Manufacturer</option>
@foreach($manufacturers as $manufacturer)
<option value="{{$manufacturer->id}}" {{ $product->manufacturer_id == $manufacturer->id ? 'selected' : '' }}>
{{$manufacturer->name}}
</option>
@endforeach
</select>
</div>
</div>

{{-- Category --}}

<div class="row mb-3">
<label class="col-sm-2 col-form-label">Category</label>
<div class="col-sm-10">
<select name="product_category_id" class="form-control">
<option value="">Select Category</option>
@foreach($categories as $category)
<option value="{{$category->id}}" {{ $product->product_category_id == $category->id ? 'selected' : '' }}>
{{$category->name}}
</option>
@endforeach
</select>
</div>
</div>

{{-- Section --}}

<div class="row mb-3">
<label class="col-sm-2 col-form-label">Section</label>
<div class="col-sm-10">
<select name="product_section_id" class="form-control">
<option value="">Select Section</option>
@foreach($sections as $section)
<option value="{{$section->id}}" {{ $product->product_section_id == $section->id ? 'selected' : '' }}>
{{$section->name}}
</option>
@endforeach
</select>
</div>
</div>

{{-- Product Type --}}

<div class="row mb-3">
<label class="col-sm-2 col-form-label">Product Type</label>
<div class="col-sm-10">
<select name="product_type_id" class="form-control">
<option value="">Select Type</option>
@foreach($types as $type)
<option value="{{$type->id}}" {{ $product->product_type_id == $type->id ? 'selected' : '' }}>
{{$type->name}}
</option>
@endforeach
</select>
</div>
</div>

{{-- Product Unit --}}

<div class="row mb-3">
<label class="col-sm-2 col-form-label">Product Unit</label>
<div class="col-sm-10">
<select name="product_unit_id" class="form-control">
<option value="">Select Unit</option>
@foreach($units as $unit)
<option value="{{$unit->id}}" {{ $product->product_unit_id == $unit->id ? 'selected' : '' }}>
{{$unit->name}}
</option>
@endforeach
</select>
</div>
</div>

{{-- UOM --}}

<div class="row mb-3">
<label class="col-sm-2 col-form-label">UOM</label>
<div class="col-sm-10">
<select name="uom_id" class="form-control">
<option value="">Select UOM</option>
@foreach($uoms as $uom)
<option value="{{$uom->id}}" {{ $product->uom_id == $uom->id ? 'selected' : '' }}>
{{$uom->name}}
</option>
@endforeach
</select>
</div>
</div>

<div class="row mb-3">
<label class="col-sm-2 col-form-label">Options</label>
<div class="col-sm-10">
<div class="form-check form-check-inline">
<input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" {{ $product->is_featured ? 'checked' : '' }}>
<label class="form-check-label" for="is_featured">Featured</label>
</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="checkbox" name="is_brand" value="1" id="is_brand" {{ $product->is_brand ? 'checked' : '' }}>
<label class="form-check-label" for="is_brand">Is Brand</label>
</div>
</div>
</div>

<div class="row mb-3">
<label for="photo" class="col-sm-2 col-form-label">Photo</label>
<div class="col-sm-10">
<input type="file" class="form-control" name="photo" id="photo">
@if($product->photo)
<img src="{{asset('img/products/'.$product->photo)}}" width="100" class="mt-2" />
@endif
</div>
</div>

<button type="submit" class="btn btn-primary">Save Changes</button>

</form>
</x-card>
@endsection