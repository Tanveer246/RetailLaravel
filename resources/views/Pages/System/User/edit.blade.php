@extends('layouts.master')
@section('title', 'Edit User')

@section('page')
<a class='btn btn-primary mb-2' href="{{route('users.index')}}">Manage</a>
<x-card title="Edit User">

<form action="{{route('users.update', $user->id)}}" method="post" enctype="multipart/form-data">
@csrf
@method("PUT")

<div class="row mb-3">
    <label for="name" class="col-sm-2 col-form-label">Name</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="name" value="{{$user->name}}" id="name" placeholder="Name">
    </div>
</div>

<div class="row mb-3">
    <label for="role_id" class="col-sm-2 col-form-label">Role</label>
    <div class="col-sm-10">
        <select name="role_id" id="role_id" class="form-control">
            @foreach($roles as $role)
                <option value="{{$role->id}}" {{$role->id == $user->role_id ? 'selected' : ''}}>{{$role->name}}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="row mb-3">
    <label for="password" class="col-sm-2 col-form-label">Password</label>
    <div class="col-sm-10">
        <input type="password" class="form-control" name="password" id="password" placeholder="Leave blank to keep current password">
    </div>
</div>

<div class="row mb-3">
    <label for="email" class="col-sm-2 col-form-label">Email</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="email" value="{{$user->email}}" id="email" placeholder="Email">
    </div>
</div>

<div class="row mb-3">
    <label for="full_name" class="col-sm-2 col-form-label">Full Name</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="full_name" value="{{$user->full_name}}" id="full_name" placeholder="Full Name">
    </div>
</div>

<div class="row mb-3">
    <label for="photo" class="col-sm-2 col-form-label">Photo</label>
    <div class="col-sm-10">
        @if($user->photo)
            <img src="{{asset('img/'.$user->photo)}}" width="80" class="mb-2 d-block border">
        @endif
        <input type="file" class="form-control" name="photo" id="photo">
    </div>
</div>

<div class="row mb-3">
    <label for="mobile" class="col-sm-2 col-form-label">Mobile</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="mobile" value="{{$user->mobile}}" id="mobile" placeholder="Mobile">
    </div>
</div>

<div class="row mb-3">
    <label for="verify_code" class="col-sm-2 col-form-label">Verify Code</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="verify_code" value="{{$user->verify_code}}" id="verify_code" placeholder="Verify Code">
    </div>
</div>

<div class="row mb-3">
    <label for="ip" class="col-sm-2 col-form-label">IP Address</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" name="ip" value="{{$user->ip}}" id="ip" placeholder="IP Address">
    </div>
</div>

<button type="submit" class="btn btn-primary">Save Change</button>
</form>
</x-card>
@endsection