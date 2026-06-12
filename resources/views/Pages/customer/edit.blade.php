@extends('layouts.master')
@section('page')
<a class='btn btn-primary mb-2' href="{{route('customers.index')}}">Manage</a>
<x-card title="Edit Customer">

<form action="{{route('customers.update', $customer->id)}}" method ="post" enctype="multipart/form-data">
@csrf
@method("PUT")
<div class="row mb-3">
<label for="name" class="col-sm-2 col-form-label">Name</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="name" value="{{$customer->name}}" id="name" placeholder="Name">
</div>
</div>

<div class="row mb-3">
<label for="mobile" class="col-sm-2 col-form-label">Mobile</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="mobile" value="{{$customer->mobile}}" id="mobile" placeholder="Mobile">
</div>
</div>

<div class="row mb-3">
<label for="email" class="col-sm-2 col-form-label">Email</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="email" value="{{$customer->email}}" id="email" placeholder="Email">
</div>
</div>

<div class="row mb-3">
<label for="address" class="col-sm-2 col-form-label">Address</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="address" value="{{$customer->address}}" id="address" placeholder="Address">
</div>
</div>

<div class="row mb-3">
<label for="postcode" class="col-sm-2 col-form-label">Postcode</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="postcode" value="{{$customer->postcode}}" id="postcode" placeholder="Postcode">
</div>
</div>

<div class="row mb-3">
<label for="city" class="col-sm-2 col-form-label">City</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="city" value="{{$customer->city}}" id="city" placeholder="City">
</div>
</div>

<div class="row mb-3">
<label for="country_id" class="col-sm-2 col-form-label">Country ID</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="country_id" value="{{$customer->country_id}}" id="country_id" placeholder="Country ID">
</div>
</div>

<div class="row mb-3">
<label for="photo" class="col-sm-2 col-form-label">Photo</label>
<div class="col-sm-10">
<input type="file" class="form-control" name="photo" id="photo">
@if($customer->photo)
<img src="{{asset('img/customers/'.$customer->photo)}}" width="100" class="mt-2" />
@endif
</div>
</div>

<button type="submit" class="btn btn-primary">Save Change</button>

</form>
</x-card>
@endsection