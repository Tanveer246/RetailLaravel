<?php
use App\Models\Company;
$company = Company::find(4); 
?>

@extends("layouts.master")

@section("page")
<div class="card mb-3">
    <div class="card-body">
        <div class="row justify-content-between align-items-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">Create Purchase Return</h5>
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="row align-items-center text-center mb-3">
            <div class="col-sm-6 text-sm-start">
              <img src="{{asset('assets/img/logos/gadget.png')}}" alt="invoice" width="180">
            </div>
            <div class="col text-sm-end mt-3 mt-sm-0">
                <h2 class="mb-3 text-danger">Purchase Return</h2>
                <h5>{{ $company->name }}</h5>
                <p class="fs--1 mb-0">{{ $company->street_address }}<br>Website: {{ $company->website }}</p>
            </div>
            <div class="col-12">
                <hr>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col">
                <h6 class="text-500">Return To (Supplier)</h6>
                <h5>
                    <select class="form-select" id="supplier">
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </h5>
                <p class="fs--1" id="supplier_address"></p>
                <p class="fs--1" id="supplier_contact"></p>
            </div>
            <div class="col-sm-auto ms-auto">
                <div class="table-responsive">
                    <table class="table table-sm table-borderless fs--1">
                        <tbody>
                            <tr>
                                <th class="text-sm-end">Return Date:</th>
                                <td><input type="date" id="return_date" class="form-control" value="{{ date('Y-m-d') }}" /></td>
                            </tr>
                          
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="table-responsive scrollbar mt-4 fs--1">
            <table class="table table-striped border-bottom">
                <thead class="light">
                    <tr class="bg-danger text-white">
                        <th class="border-0" style="width: 40%">
                            <select id="item" class="form-select">
                                <option value="">Select Product to Return</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </th>
                        <th class="border-0 text-center"><input type="number" id="qty" class="form-control" placeholder="Qty" /></th>
                        <th class="border-0 text-end"><input type="number" id="price" class="form-control" placeholder="Rate" /></th>
                        <th class="border-0 text-end">
                            <input type="button" id="add" class="btn btn-warning" value="+" />
                        </th>
                    </tr>
                </thead>
                <tbody id="cart">
                </tbody>
            </table>
        </div>

        <div class="row mt-3">
            <div class="col-lg-8">
                <label class="fw-bold">Reason for Return / Remark:</label>
                <textarea id="remark" class="form-control" rows="3" placeholder="Enter reason for returning items..."></textarea>
            </div>
            <div class="col-lg-4">
                <table class="table table-sm table-borderless fs--1 text-end">
                    <tbody>
                        <tr class="border-top">
                            <th class="text-900">Total Return Value:</th>
                            <td class="fw-semi-bold"><input class="form-control text-end" type="text" id="total" value="0.00" readonly /></td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <button class="btn btn-danger mt-3 w-100" type="button" id="save">Confirm & Save Return</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    let base_url = "{{ url('api') }}";
    let items = [];

    // 1. Fetch Supplier Details
    document.querySelector("#supplier").addEventListener("change", async (e) => {
        if (!e.target.value) return;
        try {
            let response = await fetch(`${base_url}/suppliers/${e.target.value}`);
            let res = await response.json();
            if (res.supplier) {
                let s = res.supplier;
                document.querySelector("#supplier_address").innerHTML = `<b>Email:</b> ${s.email ?? 'N/A'}`;
                document.querySelector("#supplier_contact").innerHTML = `<b>Contact No:</b> ${s.mobile ?? 'N/A'}`;
            }
        } catch (err) { console.error("Fetch error:", err); }
    });

    // 2. Add Item to Return Cart
    document.querySelector("#add").addEventListener("click", () => {
        let el = document.querySelector("#item");
        let product_id = el.value;
        let product_name = el.options[el.selectedIndex].text;
        let qty = parseFloat(document.querySelector("#qty").value) || 0;
        let price = parseFloat(document.querySelector("#price").value) || 0;

        if (product_id == "" || qty <= 0) {
            alert("Please select a product and quantity");
            return;
        }

        let json = {
            "product_id": product_id,
            "name": product_name,
            "qty": qty,
            "price": price
        };

        items.push(json);
        printCart();
        
        // Clear inputs
        document.querySelector("#qty").value = "";
        document.querySelector("#price").value = "";
    });

     // 3. Delete Item Function
    function removeItem(index) {
        items.splice(index, 1);
        printCart();
    }

    // 3. Render Table
    function printCart() {
        let cart = document.querySelector("#cart");
        let html = "";
        let total_val = 0;

        items.forEach((item, index) => {
            let line_total = item.qty * item.price;
            total_val += line_total;
            html += `<tr>
                <td>${item.name}</td>
                <td class="text-center">${item.qty}</td>
                <td class="text-end">${item.price.toFixed(2)}</td>
                <td class="text-end">${line_total.toFixed(2)}</td>
                <td class="text-center">
                <button type="button" class="btn btn-link p-0 text-danger" onclick="removeItem(${index})">
                    <span class="fas fa-trash-alt"></span>
                </button>
            </td>
            </tr>`;
        });

        cart.innerHTML = html;
        document.querySelector("#total").value = total_val.toFixed(2);
    }

    // 4. Save Return via API
    document.querySelector("#save").addEventListener("click", async () => {
        let return_date = document.getElementById("return_date").value;
        let supplier_id = document.querySelector("#supplier").value;
       

        if (!supplier_id) return alert("Select a supplier");
        if (items.length == 0) return alert("Add at least one item to return");

        if (confirm("Confirm this Purchase Return? Stock will be reduced.")) {
            let json = {
                supplier_id: supplier_id,
               
                return_date: return_date,
                remark: document.querySelector("#remark").value,
                warehouse_id: 1, // Default warehouse
                items: items 
            };

            let response = await fetch(`${base_url}/purchasereturns`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify(json)
            });

            if (response.ok) {
                alert("Purchase Return Processed!");
                // window.location.href = "{{ url('purchase-returns') }}";
            } else {
                let errorData = await response.json();
                alert("Error: " + (errorData.message || "Could not save return"));
            }
        }
    });
</script>

<link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
<script>
    new TomSelect("#supplier", { create: false });

</script>
@endsection