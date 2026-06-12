@extends("layouts.master")

@section("page")
<a class='btn btn-primary mb-2' href="{{route('suppliers.create')}}">Create</a>
<x-card title="Suppliers">
<table class="table">
    <thead>
     <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Mobile</th>
        <th>Action</th>
     </tr>
    </thead>
    <tbody>
    @foreach($suppliers as $supplier)
    <tr> 
    <td>{{$supplier->id}}</td>
    <td>{{$supplier->name}}</td>
    <td>{{$supplier->mobile}}</td>
    <td>
      <x-action view="suppliers/{{$supplier->id}}" edit="suppliers/{{$supplier->id}}/edit" delete="suppliers/{{$supplier->id}}/delete"></x-action>
    <td>
    </tr>
    @endforeach
    </tbody>
     <tr>
		<td colspan="5">      
	    {{ $suppliers->links('pagination::bootstrap-5') }}     
		
		</td>
	 </tr>
    </table>
</x-card>
@endsection