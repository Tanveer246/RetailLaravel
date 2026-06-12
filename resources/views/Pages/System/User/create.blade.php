@extends('layouts.master')
@section('title','Create User')

@section('page')
{{-- Use the route() helper to ensure the URL is correct --}}
<x-a class='btn btn-success mb-2' :href="route('users.index')">Manage</x-a>

<x-card title="Create user">
    {{-- Notice the colon (:) before action --}}
    <x-form :action="route('users.store')" method="POST">
        
        <x-input label="Name" type="text" name="name" placeholder="Name"></x-input>
        
        <x-select label="Role" name="role_id"> {{-- Fixed name --}}
            @foreach($roles as $role)
                <option value="{{$role->id}}">{{$role->name}}</option>
            @endforeach
        </x-select>

        <x-input label="Password" type="password" name="password" placeholder="Password"></x-input>
        <x-input label="Email" type="email" name="email" placeholder="Email"></x-input>
        <x-input label="Full Name" type="text" name="full_name" placeholder="Full Name"></x-input> {{-- Fixed name --}}
        
        <x-input label="Photo" type="file" name="photo"></x-input>
        
        <x-input label="Verify Code" type="text" name="verify_code" placeholder="Verify Code"></x-input> {{-- Fixed name --}}
        <x-input label="Mobile" type="text" name="mobile" placeholder="Mobile"></x-input>
        <x-input label="Ip" type="text" name="ip" placeholder="Ip"></x-input>
        <x-input label="Remember Token" type="text" name="remember_token" placeholder="Remember Token"></x-input> {{-- Fixed name --}}

        <x-submit name="save" value="Save" class="btn btn-primary"></x-submit>
    </x-form>
</x-card>
@endsection