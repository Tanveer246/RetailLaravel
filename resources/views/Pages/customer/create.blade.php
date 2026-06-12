@extends("layouts.master")
@section("page")
<a class='btn btn-success mb-2' href="{{route('customers.index')}}">Manage</a>
<x-card title="Create Customer">

<form action="{{route('customers.store')}}" method ="post" enctype="multipart/form-data">
@csrf
<x-input label="Name" name="name" placeholder="Name"></x-input>

<div class="row mb-3">
<label for="mobile" class="col-sm-2 col-form-label">Mobile</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="mobile" id="mobile" placeholder="Mobile">
</div>
</div>

<div class="row mb-3">
<label for="email" class="col-sm-2 col-form-label">Email</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="email" id="email" placeholder="Email">
</div>
</div>

<div class="row mb-3">
<label for="address" class="col-sm-2 col-form-label">Address</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="address" id="address" placeholder="Address">
</div>
</div>

<div class="row mb-3">
<label for="postcode" class="col-sm-2 col-form-label">Postcode</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="postcode" id="postcode" placeholder="Postcode">
</div>
</div>

<div class="row mb-3">
<label for="city" class="col-sm-2 col-form-label">City</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="city" id="city" placeholder="City">
</div>
</div>

<div class="row mb-3">
<label for="country_id" class="col-sm-2 col-form-label">Country ID</label>
<div class="col-sm-10">
<input type="text" class="form-control" name="country_id" id="country_id" placeholder="Country ID">
</div>
</div>

<div class="row mb-3">
<label for="photo" class="col-sm-2 col-form-label">Photo</label>
<div class="col-sm-10">
<input type="file" class="form-control" name="photo" id="photo">
</div>
</div>

<button type="submit" class="btn btn-primary">Save</button>

</form>
</x-card>
@endsection