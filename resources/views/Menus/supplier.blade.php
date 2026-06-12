<a class="nav-link dropdown-indicator" 
   href="#supplier-menu" 
   role="button" 
   data-bs-toggle="collapse" 
   aria-expanded="false" 
   aria-controls="supplier-menu"> <div class="d-flex align-items-center">
    <span class="nav-link-icon">
        <span class="fas fa-truck"></span> </span>
    <span class="nav-link-text ps-1">Supplier</span>
  </div>
</a>

<ul class="nav collapse" id="supplier-menu"> <li class="nav-item">
    <a class="nav-link" href="{{url('suppliers/create')}}">
      <div class="d-flex align-items-center">
        <span class="nav-link-text ps-1">Create Supplier</span>
      </div>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{url('suppliers')}}">
      <div class="d-flex align-items-center">
        <span class="nav-link-text ps-1">Manage Supplier</span>
      </div>
    </a>
  </li>
</ul>