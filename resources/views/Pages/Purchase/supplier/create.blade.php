@extends("layouts.master")
@section("page")
<a class='btn btn-success mb-2' href="{{route('suppliers.index')}}">Manage</a>
<x-card title="Create Supplier">
<form action="{{route('suppliers.store')}}" method ="post" enctype="multipart/form-data">
@csrf
<x-input label="Name" name="name" placeholder="Name"></x-input>

<div class="row mb-3">
	<label for="mobile" class="col-sm-2 col-form-label">Mobile</label>
	<div class="col-sm-10">
		<input type = "text" class="form-control" name="mobile" id="mobile" placeholder="Mobile">
	</div>
</div>

<div class="row mb-3">
	<label for="email" class="col-sm-2 col-form-label">Email</label>
	<div class="col-sm-10">
		<input type = "text" class="form-control" name="email" id="email" placeholder="Email">
	</div>
</div>
<div class="row mb-3">
	<label for="photo" class="col-sm-2 col-form-label">Photo</label>
	<div class="col-sm-10">
		<input type = "file" class="form-control" name="photo" id="photo" placeholder="Photo">
	</div>
</div>

<button type="submit" class="btn btn-primary">Save</button>
</form>
</x-card>
@endsection

