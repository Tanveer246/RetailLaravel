<form class="form" action="{{url($action)}}" method="post" enctype="multipart/form-data">
     @csrf
     {{$slot}}    
</form>

