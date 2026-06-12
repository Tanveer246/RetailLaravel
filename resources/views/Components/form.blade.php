@props(['action', 'method' => 'POST'])

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="form">
    @csrf
    @if(strtoupper($method) !== 'POST' && strtoupper($method) !== 'GET')
        @method($method)
    @endif
    {{ $slot }}
</form>