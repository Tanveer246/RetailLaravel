<?php

namespace App\Http\Controllers\Purchase;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Purchase\Supplier;


class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {         
       
         $suppliers = Supplier::paginate(5);
		 return view("pages.purchase.supplier.index",["suppliers"=>$suppliers]);
    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       
        return view("pages.purchase.supplier.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {       
        $supplier = new Supplier;
		$supplier->name=$request->name;
		$supplier->mobile=$request->mobile;
		$supplier->email=$request->email;
		if(isset($request->photo)){
			$supplier->photo=$request->photo;
		}
		
		$supplier->save();

		if(isset($request->photo)){
			$imageName=$supplier->id.'.'.$request->photo->extension();
			$supplier->photo=$imageName;
			$supplier->update();
			$request->photo->move(public_path('img'),$imageName);
		}

		return back()->with('success', 'Created Successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $supplier = Supplier::find($id);
		return view("pages.purchase.supplier.show",["supplier"=>$supplier]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        return view("pages.purchase.supplier.edit",["supplier"=>$supplier]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $supplier = Supplier::find($supplier->id);
		$supplier->name=$request->name;
		$supplier->mobile=$request->mobile;
		$supplier->email=$request->email;
		if(isset($request->photo)){
			$supplier->photo=$request->photo;
		}
		

		$supplier->save();
		if(isset($request->photo)){
			$imageName=$supplier->id.'.'.$request->photo->extension();
			$supplier->photo=$imageName;
			$supplier->update();
			$request->photo->move(public_path('img'),$imageName);
		}

		return redirect()->route("suppliers.index")->with('success','Updated Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete($id){
         $supplier = Supplier::find($id);
         return view("pages.purchase.supplier.delete",["supplier"=>$supplier]);
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
		return redirect()->route("suppliers.index")->with('success', 'Deleted Successfully.');
    }
}
