<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::paginate(5);
        return view("pages.customer.index", ["customers" => $customers]);
    }

    public function create()
    {
        return view("pages.customer.create");
    }

    public function store(Request $request)
    {
        $customer = new Customer;
        $customer->name = $request->name;
        $customer->mobile = $request->mobile;
        $customer->email = $request->email;
        $customer->address = $request->address;
        $customer->postcode = $request->postcode;
        $customer->country_id = $request->country_id;
        $customer->city = $request->city;

        if (isset($request->photo)) {
            $customer->photo = $request->photo;
        }

        $customer->save();

        if (isset($request->photo)) {
            $imageName = $customer->id . '.' . $request->photo->extension();
            $customer->photo = $imageName;
            $customer->update();
            $request->photo->move(public_path('img/customers'), $imageName);
        }

        return back()->with('success', 'Customer Created Successfully.');
    }

    public function show(string $id)
    {
        $customer = Customer::find($id);
        return view("pages.customer.show", ["customer" => $customer]);
    }

    public function edit(string $id)
    {
        $customer = Customer::find($id);
        return view("pages.customer.edit", ["customer" => $customer]);
    }

    public function update(Request $request, string $id)
    {
        $customer = Customer::find($id);
        $customer->name = $request->name;
        $customer->mobile = $request->mobile;
        $customer->email = $request->email;
        $customer->address = $request->address;
        $customer->postcode = $request->postcode;
        $customer->country_id = $request->country_id;
        $customer->city = $request->city;

        if (isset($request->photo)) {
            $imageName = $customer->id . '.' . $request->photo->extension();
            $customer->photo = $imageName;
            $request->photo->move(public_path('img/customers'), $imageName);
        }

        $customer->save();

        return redirect()->route("customers.index")->with('success', 'Customer Updated Successfully.');
    }

    public function delete($id)
    {
        $customer = Customer::find($id);
        return view("pages.customer.delete", ["customer" => $customer]);
    }

    public function destroy(string $id)
    {
        $customer = Customer::find($id);
        $customer->delete();
        return redirect()->route("customers.index")->with('success', 'Customer Deleted Successfully.');
    }
}