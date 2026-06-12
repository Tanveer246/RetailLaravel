<a class="nav-link dropdown-indicator" href="#purchasereturn" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="purchase">
  <div class="d-flex align-items-center">
    <span class="nav-link-icon">
      <span class="fas fa-shopping-cart"></span> </span>
    <span class="nav-link-text ps-1">Purchase Return</span>
  </div>
</a>

<ul class="nav collapse" id="purchasereturn">
  <li class="nav-item">
    <a class="nav-link" href="{{ url('purchasereturns/create') }}">
      <div class="d-flex align-items-center">
        <span class="nav-link-text ps-1">Create Purchase Return</span>
      </div>
    </a>
  </li>
  
  <li class="nav-item">
    <a class="nav-link" href="{{ url('purchasereturns') }}">
      <div class="d-flex align-items-center">
        <span class="nav-link-text ps-1">Manage Purchase Return</span>
      </div>
    </a>
  </li>
</ul>