<?php

namespace App\Http\Controllers\Api\Inventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Inventory\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products=Product::all();
        return json_encode(["products"=>$products]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $product=new Product();
        $product->barcode=$request->barcode;
        $product->name=$request->name;
        $product->offer_price=$request->offer_price;
        $product->regular_price=$request->regular_price;
        $product->uom_id=$request->uom_id;
        $product->product_section_id=$request->product_section_id;
        $product->product_unit_id=$request->product_unit_id;
        $product->product_category_id=$request->product_category_id;
        $product->manufacturer_id=$request->manufacturer_id;
        $product->product_type_id=$request->product_type_id;
        $product->description=$request->description;
        $product->star=$request->star;
        $product->save();

          if($request->hasFile('photo')){
            //upload file
			$imageName=$product->id.'.'.$request->photo->extension();			
			$request->photo->move(public_path('img'),$imageName);
            //update database
            $product->photo=$imageName;
			$product->update();
		}
       
        return json_encode(["id"=>$product->id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $product=Product::find($id);
        return json_encode(["product"=>$product]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $product=Product::find($id);        
         $product->name=$request->name;
        // $product->barcode=$request->barcode;
        // $product->offer_price=$request->offer_price;
        // $product->regular_price=0;
        // $product->uom_id=$request->uom_id;
        // $product->product_section_id=$request->product_section_id;
        // $product->product_unit_id=$request->product_unit_id;
        // $product->product_category_id=$request->product_category_id;
        // $product->manufacturer_id=$request->manufacturer_id;
        // $product->product_type_id=$request->product_type_id;
        // $product->description=$request->description;
        // $product->star=1;
        // $product->updated_at=date("Y-m-d");
        // $product->update();

        //   if($request->hasFile('photo')){
        //     //upload file
		// 	$imageName=$product->id.'.'.$request->photo->extension();			
		// 	$request->photo->move(public_path('img'),$imageName);
        //     //update database
        //     $product->photo=$imageName;
		// 	$product->update();
		//   }
       
        return json_encode(["status"=>$request->name]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return json_encode(["id"=>$id]);
    }
}
