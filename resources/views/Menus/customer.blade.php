<a class="nav-link dropdown-indicator" href="#menu-customer" role="button" data-bs-toggle="collapse" aria-expanded="false"
  aria-controls="menu-customer">
  <div class="d-flex align-items-center">
    <span class="nav-link-icon"><span class="fas fa-users"></span></span>
    <span class="nav-link-text ps-1">Customer</span>
  </div>
</a>

<ul class="nav collapse" id="menu-customer">
  <li class="nav-item">
    <a class="nav-link" href="{{url('customers/create')}}">
      <div class="d-flex align-items-center">
        <span class="nav-link-text ps-1">Create Customer</span>
      </div>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{url('customers')}}">
      <div class="d-flex align-items-center">
        <span class="nav-link-text ps-1">Manage Customer</span>
      </div>
    </a>
  </li>
</ul>