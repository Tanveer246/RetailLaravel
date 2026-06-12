<!-- parent pages-->
<a class="nav-link dropdown-indicator" href="#order" role="button" data-bs-toggle="collapse" aria-expanded="false"
  aria-controls="order">
  <div class="d-flex align-items-center"><span class="nav-link-icon"><span
        class="fas fa-envelope-open"></span></span><span class="nav-link-text ps-1">Sales</span>
  </div>
</a>
<ul class="nav collapse" id="order">
  <li class="nav-item"><a class="nav-link" href="{{url('sales/orders/create')}}">
      <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Create Invoice</span>
      </div>
    </a>
    <!-- more inner pages-->
  </li>
  <li class="nav-item"><a class="nav-link" href="{{url('sales/orders')}}">
      <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Manage Invoice</span>
      </div>
    </a>
    <!-- more inner pages-->
  </li>
 
   
</ul>