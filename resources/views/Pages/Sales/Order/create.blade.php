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
                <h5 class="mb-2 mb-md-0">Create Sales Order</h5>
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
                <h2 class="mb-3 text-primary">Order</h2>
                <h5>{{$company->name}}</h5>
                <p class="fs--1 mb-0">{{$company->street_address}}<br>Website: {{$company->website}}</p>
            </div>
            <div class="col-12"><hr></div>
        </div>

        <div class="row align-items-center">
            <div class="col">
                <h6 class="text-500">Order to</h6>
                <h5>
                    <select class="form-select" id="customer">
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                        <option value="{{$customer->id}}">{{$customer->name}}</option>
                        @endforeach
                    </select>
                </h5>
                <p class="fs--1" id="customer_address"></p>
                <p class="fs--1" id="contact"></p>
            </div>
            <div class="col-sm-auto ms-auto">
                <div class="table-responsive">
                    <table class="table table-sm table-borderless fs--1">
                        <tbody>
                            <tr>
                                <th class="text-sm-end">Order Date:</th>
                                <td><input type="date" id="order_date" class="form-control" value="{{ date('Y-m-d') }}" /></td>
                            </tr>
                            <tr>
                                <th class="text-sm-end">Delivery Date:</th>
                                <td><input type="date" id="delivery_date" class="form-control" value="{{ date('Y-m-d') }}" /></td>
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
                        <th class="border-0">Product</th>
                        <th class="border-0 text-center" style="width: 100px;">Qty</th>
                        <th class="border-0 text-end" style="width: 120px;">Price</th>
                        <th class="border-0 text-end" style="width: 100px;">Discount</th>
                        <th class="border-0 text-end" style="width: 100px;">Total</th>
                        <th class="border-0 text-center">Action</th>
                    </tr>
                    <tr>
                        <td>
                            <select id="item" class="form-select">
                                @foreach($products as $product)
                                <option value="{{$product->id}}">{{$product->name}}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="number" id="qty" class="form-control" placeholder="Qty" /></td>
                        <td><input type="number" id="price" class="form-control text-end" placeholder="Price" /></td>
                        <td><input type="number" id="discount" class="form-control text-end" value="0" /></td>
                        <td></td>
                        <td class="text-center">
                            <button type="button" id="add" class="btn btn-sm btn-info">+</button>
                        </td>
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
                            <td class="fw-semi-bold"><input class="form-control text-end" type="text" id="subtotal_display" readonly /></td>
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
                            <th class="text-900 fs-0">Grand Total:</th>
                            <td class="fw-bold"><input class="form-control text-end fw-bold text-primary" type="text" id="total" readonly /></td>
                        </tr>
                        <tr>
                            <th class="text-success">Paid Amount:</th>
                            <td><input class="form-control text-end border-success" type="number" id="paid_amount" placeholder="0.00" /></td>
                        </tr>
                        <tr>
                            <th class="text-danger">Due Amount:</th>
                            <td><input class="form-control text-end text-danger fw-bold" type="text" id="due_amount" readonly /></td>
                        </tr>
                        <tr>
                            <td colspan="2" class="text-end pt-3">
                                <button class="btn btn-primary px-5" type="button" id="save">Save Order</button>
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

    // 1. Fetch Customer Info
    document.querySelector("#customer").addEventListener("change", async (e) => {
        if(!e.target.value) return;
        let response = await fetch(`${base_url}/customers/${e.target.value}`, {
            method: "GET",
            headers: { "Accept": "application/json" }
        });
        let res = await response.json();
        let customer = res.customer;
        document.querySelector("#customer_address").innerHTML = `<b>Email:</b> ${customer.email}<br><b>Address:</b> ${customer.address}`;
        document.querySelector("#contact").innerHTML = `<b>Contact No:</b> ${customer.mobile}`;
    });

    // 2. Add Item to Cart
    document.querySelector("#add").addEventListener("click", () => {
        let el = document.querySelector("#item");
        let product_id = el.value;
        let product_name = el.options[el.selectedIndex].text;
        let qty = parseFloat(document.querySelector("#qty").value) || 0;
        let price = parseFloat(document.querySelector("#price").value) || 0;
        let discount = parseFloat(document.querySelector("#discount").value) || 0;

        if (qty <= 0 || price <= 0) {
            alert("Please enter valid quantity and price");
            return;
        }

        let item = {
            product_id: product_id,
            name: product_name,
            qty: qty,
            price: price,
            vat: 0,
            discount: discount,
            line_total: (qty * price) - discount
        };

        items.push(item);
        
        // Clear inputs
        document.querySelector("#qty").value = "";
        document.querySelector("#price").value = "";
        document.querySelector("#discount").value = "0";
        
        printCart();
    });

    // 3. Delete Item Function
    function removeItem(index) {
        items.splice(index, 1);
        printCart();
    }

    // 4. Print Cart & Calculate
    function printCart() {
        let cart = document.querySelector("#cart");
        let html = "";
        let subtotal = 0;

        items.forEach((item, index) => {
            subtotal += item.line_total;
            html += `<tr>
                <td>${item.name}</td>
                <td class="text-center">${item.qty}</td>
                <td class="text-end">${item.price.toFixed(2)}</td>
                <td class="text-end">${item.discount.toFixed(2)}</td>
                <td class="text-end">${item.line_total.toFixed(2)}</td>
                <td class="text-center">
                    <button class="btn btn-link p-0 text-danger" onclick="removeItem(${index})">
                        <span class="fas fa-trash-alt"></span>
                    </button>
                </td>
            </tr>`;
        });

        cart.innerHTML = html;
        calculateSummary(subtotal);
    }

    // 5. Final Calculations (VAT, Discount, Paid, Due)
    function calculateSummary(subtotalValue) {
        // If subtotalValue isn't passed (from manual input triggers), calculate from array
        let subtotal = subtotalValue !== undefined ? subtotalValue : items.reduce((acc, obj) => acc + obj.line_total, 0);
        
        let overallDiscount = parseFloat(document.querySelector("#overall_discount").value) || 0;
        let vat = (subtotal - overallDiscount) * 0.05;
        let total = (subtotal + vat) - overallDiscount;
        let paid = parseFloat(document.querySelector("#paid_amount").value) || 0;
        let due = total - paid;

        document.querySelector("#subtotal_display").value = subtotal.toFixed(2);
        document.querySelector("#vat").value = vat.toFixed(2);
        document.querySelector("#total").value = total.toFixed(2);
        document.querySelector("#due_amount").value = due.toFixed(2);
    }

    // Listeners for Summary Inputs
    document.querySelector("#overall_discount").addEventListener("input", () => calculateSummary());
    document.querySelector("#paid_amount").addEventListener("input", () => calculateSummary());

    // 6. Save to Database
    document.querySelector("#save").addEventListener("click", async () => {
        let order_date = document.getElementById("order_date").value;
        let delivery_date = document.getElementById("delivery_date").value;
        let customer_id = document.querySelector("#customer").value;

        if (!customer_id) return alert("Select a customer");
        if (items.length === 0) return alert("Cart is empty");

        if (confirm("Confirm Save Order?")) {
            let json = {
                customer_id: customer_id,
                order_date: order_date,
                delivery_date: delivery_date,
                order_total: document.querySelector("#total").value,
                paid_amount: document.querySelector("#paid_amount").value || 0,
                discount: document.querySelector("#overall_discount").value || 0,
                vat: document.querySelector("#vat").value,
                items: items
            };

            let response = await fetch(`${base_url}/orders`, {
                method: "POST",
                headers: { "Content-Type": "application/json", "Accept": "application/json" },
                body: JSON.stringify(json)
            });

            let res = await response.json();
            if (res.success) {
                alert("Order Saved Successfully!");
                window.location.reload(); // Reset page
            } else {
                alert("Error: " + res.message);
            }
        }
    });
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

@endsection