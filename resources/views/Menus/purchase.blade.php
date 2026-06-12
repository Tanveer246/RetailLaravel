<a class="nav-link dropdown-indicator" href="#purchase" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="purchase">
  <div class="d-flex align-items-center">
    <span class="nav-link-icon">
      <span class="fas fa-shopping-cart"></span> </span>
    <span class="nav-link-text ps-1">Purchase</span>
  </div>
</a>

<ul class="nav collapse" id="purchase">
  <li class="nav-item">
    <a class="nav-link" href="{{ url('purchases/create') }}">
      <div class="d-flex align-items-center">
        <span class="nav-link-text ps-1">Create Invoice</span>
      </div>
    </a>
  </li>
  
  <li class="nav-item">
    <a class="nav-link" href="{{ url('purchases') }}">
      <div class="d-flex align-items-center">
        <span class="nav-link-text ps-1">Manage Invoice</span>
      </div>
    </a>
  </li>
</ul>