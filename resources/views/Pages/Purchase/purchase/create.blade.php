<?php
use App\Models\Company;
// Assuming you want to keep the same company header logic
$company = Company::find(4); 
?>

@extends("layouts.master")

@section("page")
<div class="card mb-3">
    <div class="card-body">
        <div class="row justify-content-between align-items-center">
            <div class="col-md">
                <h5 class="mb-2 mb-md-0">Create Purchase Order</h5>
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
                <h2 class="mb-3">Purchase Invoice</h2>
                <h5>{{ $company->name }}</h5>
                <p class="fs--1 mb-0">{{ $company->street_address }}<br>Website: {{ $company->website }}</p>
            </div>
            <div class="col-12">
                <hr>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col">
                <h6 class="text-500">Purchase From (Supplier)</h6>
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
                                <th class="text-sm-end">Purchase Date:</th>
                                <td><input type="date" id="purchase_date" class="form-control" value="{{ date('Y-m-d') }}" /></td>
                            </tr>
                            <tr>
                                <th class="text-sm-end">Expected Delivery:</th>
                                <td><input type="date" id="delivery_date" class="form-control" /></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="table-responsive scrollbar mt-4 fs--1">
            <table class="table table-striped border-bottom">
                <thead class="light">
                    <tr class="bg-primary text-white">
                        <th class="border-0" style="width: 40%">
                            <select id="item" class="form-select">
                                <option value="">Select Product</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </th>
                        <th class="border-0 text-center"><input type="number" id="qty" class="form-control" placeholder="Qty" /></th>
                        <th class="border-0 text-end"><input type="number" id="price" class="form-control" placeholder="Cost Price" /></th>
                        <th class="border-0 text-end"><input type="number" id="discount" class="form-control" placeholder="Discount" /></th>
                        <th class="border-0 text-end">
                            <input type="button" id="add" class="btn btn-info" value="+" />
                        </th>
                    </tr>
                </thead>
                <tbody id="cart">
                    </tbody>
            </table>
        </div>

        <div class="row justify-content-end">
            <div class="col-auto">
                <table class="table table-sm table-borderless fs--1 text-end">
                    <tbody>
                        <tr>
                            <th class="text-900">Subtotal:</th>
                            <td class="fw-semi-bold"><input class="form-control text-end" type="text" id="subtotal" readonly /> </td>
                        </tr>
                        <tr>
                            <th class="text-900">Overall Discount:</th>
                            <td class="fw-semi-bold"><input class="form-control text-end" type="number" id="overall_discount" value="0" /></td>
                        </tr>
                        <tr>
                            <th class="text-900">VAT (5%):</th>
                            <td class="fw-semi-bold"><input class="form-control text-end" type="text" id="vat" readonly /></td>
                        </tr>
                        <tr class="border-top">
                            <th class="text-900">Net Total:</th>
                            <td class="fw-semi-bold"><input class="form-control text-end" type="text" id="total" readonly /></td>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <button class="btn btn-primary mt-3" type="button" id="save">Save Purchase</button>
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
    let subtotal_total = 0;

    // 1. Fetch Supplier Details on Change
    // Updated Change Event
document.querySelector("#supplier").addEventListener("change", async (e) => {
    if (!e.target.value) return;
    
    try {
        let response = await fetch(`${base_url}/suppliers/${e.target.value}`, {
            method: "GET",
            headers: { "Accept": "application/json" }
        });
        
        let res = await response.json();
        
        // Safety check: Make sure supplier exists in the response
        if (res.supplier) {
            let s = res.supplier;
            // Note: Since 'address' isn't in your DB, I'm using 'email' or a placeholder
            document.querySelector("#supplier_address").innerHTML = `<b>Email:</b> ${s.email ?? 'N/A'}`;
            document.querySelector("#supplier_contact").innerHTML = `<b>Contact No:</b> ${s.mobile ?? 'N/A'}`;
        }
    } catch (err) {
        console.error("Fetch error:", err);
    }
});

    // 2. Add Item to Cart
    document.querySelector("#add").addEventListener("click", () => {
        let el = document.querySelector("#item");
        let product_id = el.value;
        let product_name = el.options[el.selectedIndex].text;
        let qty = parseFloat(document.querySelector("#qty").value) || 0;
        let price = parseFloat(document.querySelector("#price").value) || 0;
        let discount = parseFloat(document.querySelector("#discount").value) || 0;

        if (product_id == "" || qty <= 0) {
            alert("Please select a product and quantity");
            return;
        }

        let json = {
            "product_id": product_id,
            "name": product_name,
            "qty": qty,
            "price": price,
            "vat": 0,
            "discount": discount
        };

        items.push(json);
        printCart();
        
        // Clear inputs
        document.querySelector("#qty").value = "";
        document.querySelector("#price").value = "";
        document.querySelector("#discount").value = "";
    });


     // 3. Delete Item Function
    function removeItem(index) {
        items.splice(index, 1);
        printCart();
    }

    // 3. Render Table and Calculate
    function printCart() {
        let cart = document.querySelector("#cart");
        let html = "";
        subtotal_total = 0;

        items.forEach((item, index) => {
            let line_total = (item.qty * item.price) - item.discount;
            subtotal_total += line_total;
            html += `<tr>
                <td>${item.name}</td>
                <td class="text-center">${item.qty}</td>
                <td class="text-end">${item.price}</td>
                <td class="text-end">${item.discount}</td>
                <td class="text-end">${line_total.toFixed(2)}</td>
                <td class="text-center">
                <button type="button" class="btn btn-link p-0 text-danger" onclick="removeItem(${index})">
                    <span class="fas fa-trash-alt"></span>
                </button>
            </td>
            </tr>`;
        });

        cart.innerHTML = html;
        CalOrder();
    }

    function CalOrder() {
        let overall_discount = parseFloat(document.querySelector("#overall_discount").value) || 0;
        let vat = (subtotal_total - overall_discount) * 0.05;
        let total = (subtotal_total + vat) - overall_discount;

        document.querySelector("#subtotal").value = subtotal_total.toFixed(2);
        document.querySelector("#vat").value = vat.toFixed(2);
        document.querySelector("#total").value = total.toFixed(2);
    }

    document.querySelector("#overall_discount").addEventListener("input", CalOrder);

    // 4. Save Purchase via API
    document.querySelector("#save").addEventListener("click", async () => {
        let purchase_date = document.getElementById("purchase_date").value;
        let delivery_date = document.getElementById("delivery_date").value;
        let supplier_id = document.querySelector("#supplier").value;

        if (!supplier_id) return alert("Select a supplier");
        if (!purchase_date) return alert("Select purchase date");
        if (items.length == 0) return alert("Add at least one item");

        if (confirm("Confirm Purchase Order?")) {
            let json = {
                supplier_id: supplier_id,
                purchase_date: purchase_date,
                delivery_date: delivery_date,
                purchase_total: document.querySelector("#total").value,
                paid_amount: document.querySelector("#total").value, // Assuming full payment
                status_id: 1,
                discount: document.querySelector("#overall_discount").value,
                vat: document.querySelector("#vat").value,
                remark: "Purchase",
                shipping_address: "Dhaka Branch",
                items: items // This matches your $data->products in Core PHP
            };

            let response = await fetch(`${base_url}/purchases`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}" // Laravel Security
                },
                body: JSON.stringify(json)
            });

            let res = await response.json();
            if (response.ok) {
                alert("Purchase Saved Successfully!");
                window.location.href = "{{ url('purchases') }}";
            } else {
                alert("Error saving purchase");
            }
        }
    });
</script>

<link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
<script>
    new TomSelect("#supplier", { create: false, sortField: { field: "text", direction: "asc" } });
</script>
@endsection