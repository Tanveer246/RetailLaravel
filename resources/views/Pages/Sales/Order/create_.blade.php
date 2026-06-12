@extends("layouts.master")

@section("page")
<style>
    .invoice-box {
  background: #fff;
  max-width: 800px;
  margin: auto;
  padding: 30px;
  border: 1px solid #ccc;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h1 {
  text-align: center;
  margin-bottom: 20px;
}

.company-details {
  display: flex;
  justify-content: space-between;
  margin-bottom: 30px;
}

.invoice-info {
  margin-bottom: 20px;
}

.items {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

.items th, .items td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: left;
}

.items th {
  background-color: #f0f0f0;
}

.total {
  text-align: right;
  margin-bottom: 20px;
}

.notes {
  font-size: 0.9em;
  color: #555;
}
</style>

<div class="invoice-box">
    <h1>ORDER</h1>
    <div class="company-details">
      <div>
        <strong>From:</strong><br>
        Your Company Name<br>
        123 Street, City, Country<br>
        Email: you@example.com
      </div>
      <div>
        <strong>To:</strong><br>
        <select id="customer">
            @foreach($customers as $customer)
             <option value="{{$customer->id}}">{{$customer->name}}</option>
            @endforeach
        </select><br>
        456 Client Address<br>
        Email: client@example.com
      </div>
    </div>

    <div class="invoice-info">
      <p><strong>Invoice #: </strong>INV-0001</p>
      <p><strong>Date: </strong>July 3, 2025</p>
      <p><strong>Due Date: </strong>July 10, 2025</p>
    </div>

    <table class="items">
      <thead>
        <tr>
          <th>#</th>
          <th>Description</th>
          <th>Qty</th>
          <th>Unit Price</th>
          <th>Total</th>
        </tr>
        <tr>
          <th>#</th>
          <th>
            <select id="item">
            @foreach($products as $product)
             <option value="{{$product->id}}">{{$product->name}}</option>
            @endforeach
          </select></th>
          <th><input type="text" id="qty" /></th>
          <th><input type="text" id="price" /></th>
          <th><input type="button" id="add" value="Add" /></th>
        </tr>
      </thead>
      <tbody id="cart">      
       
      </tbody>
    </table>

    <div class="total">
      <p><strong>Subtotal:</strong><span id="subtotal"> $000.00</span></p>
      <p><strong>Tax (5%):</strong> $30.00</p>
      <p><strong>Total:</strong> $630.00</p>
    </div>
    <div>
    <input class="btn btn-primary" type="button" value="Save" id="save" />
   </div>
    <div class="notes">
      <p><strong>Note:</strong> Thank you for your business. Please make the payment by the due date.</p>
    </div>
  </div>

  
  <script>
      let base_url="http://127.0.0.1:8000/api";
    let add=document.querySelector("#add");
    let items=[];
    add.addEventListener("click",()=>{    

        let el=document.querySelector("#item");
        //console.log(el);
        let product_id= el.value;
        let product_name= el.options[el.selectedIndex].text;
        let qty=document.querySelector("#qty").value;
        let price=document.querySelector("#price").value;
    
        let json={"id":product_id,"name":product_name,"qty":qty,"price":price,"vat":0,"discount":0}
        items.push(json);
        printCart();
   });

   function printCart(){    
    let cart=document.querySelector("#cart");
     let html="";
     let invoice_total=0;
     items.forEach((item)=>{  
        let line_total=item.qty*item.price;
        invoice_total+=line_total;
        html+=`<tr>
          <td>${item.id}</td>
          <td>${item.name}</td>
          <td>${item.qty}</td>
          <td>${item.price}</td>
          <td>${line_total}</td>
        </tr>`
    });

    cart.innerHTML=html;
    document.querySelector("#subtotal").innerHTML=invoice_total;
   }

   let save=document.querySelector("#save");

   save.addEventListener("click",async ()=>{

     if(confirm("Are you sure?")){
      let customer_id=document.querySelector("#customer").value;
      let subtotal=document.querySelector("#subtotal").innerHTML;

        let json={
        customer_id:customer_id,
        created_at:"2025-07-02 23:22:00",
        invoice_total:subtotal,
        paid_total:subtotal,
        discount:"0",
        remark:"NA",
        shipping_address:"NA",
        items:items
        }

       // console.log(json);

         let response=await fetch(`${base_url}/orders`,{
            method:"POST",
            headers:{"Content-Type":"application/json"},
            body:JSON.stringify(json)
        });

      let res=response.json();
      console.log(res);

      items=[];
      printCart();
    }

   });


 </script>
  @endsection