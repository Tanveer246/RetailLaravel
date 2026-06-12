<div class="form-group row mb-3">        
    <label for="{{$name}}" class="col-form-label col-sm-2 pt-0">{{$label}}</label> 
    <div class="col-sm-10">
          <select id="{{$name}}" name="{{$name}}" class="form-select" style="width:100%">          
            {{$slot}}             
          </select>     
   </div>
</div>