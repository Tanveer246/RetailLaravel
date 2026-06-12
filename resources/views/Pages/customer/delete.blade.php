@extends("layouts.master")
@section('page')
<a class='btn btn-success mb-2' href="{{route('customers.index')}}">Manage</a>
<x-card title="View Customer">

<table class='table table-striped text-nowrap'>
<tbody>
<tr><th>Id</th><td>{{$customer->id}}</td></tr>
<tr><th>Name</th><td>{{$customer->name}}</td></tr>
<tr><th>Mobile</th><td>{{$customer->mobile}}</td></tr>
<tr><th>Email</th><td>{{$customer->email}}</td></tr>
<tr><th>Address</th><td>{{$customer->address}}</td></tr>
<tr><th>Postcode</th><td>{{$customer->postcode}}</td></tr>
<tr><th>City</th><td>{{$customer->city}}</td></tr>
<tr><th>Country ID</th><td>{{$customer->country_id}}</td></tr>
<tr><th>Photo</th><td><img src="{{asset('img/customers/'.$customer->photo)}}" width="100" /></td></tr>
</tbody>
</table>
<form action="{{route('customers.destroy',$customer->id)}}" method="POST">
@csrf
@method("DELETE")
<button type="submit" class="btn btn-danger">Delete</button>
</form>
</x-card>
@endsection