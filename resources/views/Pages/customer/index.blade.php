
@extends("layouts.master")

@section("page")
<a class='btn btn-primary mb-2' href="{{route('customers.create')}}">Create</a>
<x-card title="Customers">

<table class="table">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Mobile</th>

<th>Actionsgit add .</th>
</tr>
</thead>
<tbody>
@foreach($customers as $customer)
<tr>
<td>{{$customer->id}}</td>
<td>{{$customer->name}}</td>
<td>{{$customer->mobile}}</td>
<td>
<x-action view="customers/{{$customer->id}}" edit="customers/{{$customer->id}}/edit" delete="customers/{{$customer->id}}/delete"></x-action>
</td>
</tr>
@endforeach
</tbody>
<tfoot>
<tr>
<td colspan="5">

{{ $customers->links('pagination::bootstrap-5') }}

</td>

</tr>

</tfoot>

</table>

</x-card>

@endsection