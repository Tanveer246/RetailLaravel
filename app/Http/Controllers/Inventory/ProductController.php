<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inventory\Product;
use App\Models\Inventory\productbrand;
use App\Models\Inventory\productcategory;
use App\Models\Inventory\producttype;
use App\Models\Inventory\productunit;
use App\Models\Inventory\section;
use App\Models\Inventory\uom;
use App\Models\Inventory\Manufacturer;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(5);
        return view("pages.inventory.product.index", ["products" => $products]);
    }

    public function create()
{
    $manufacturers = Manufacturer::all();
    $uoms = Uom::all();
    $categories = ProductCategory::all();
    $types = ProductType::all();
    $sections = Section::all();
    $units = ProductUnit::all();

    return view("pages.inventory.product.create", compact(
        'manufacturers',
        'uoms',
        'categories',
        'types',
        'sections',
        'units'
    ));
}  

    public function store(Request $request)
    {
        $product = new Product;
        $product->name = $request->name;
        $product->offer_price = $request->offer_price;
        $product->regular_price = $request->regular_price;
        $product->manufacturer_id = $request->manufacturer_id;
        $product->description = $request->description;
        $product->product_category_id = $request->product_category_id;
        $product->product_section_id = $request->product_section_id;
        $product->is_featured = $request->is_featured ?? 0;
        $product->star = $request->star ?? 0;
        $product->is_brand = $request->is_brand ?? 0;
        $product->offer_discount = $request->offer_discount;
        $product->uom_id = $request->uom_id;
        $product->weight = $request->weight;
        $product->barcode = $request->barcode;
        $product->product_type_id = $request->product_type_id;
        $product->product_unit_id = $request->product_unit_id;

        if (isset($request->photo)) {
            $product->photo = $request->photo;
        }

        $product->save();

        if (isset($request->photo)) {
            $imageName = $product->id . '.' . $request->photo->extension();
            $product->photo = $imageName;
            $product->update();
            $request->photo->move(public_path('img/products'), $imageName);
        }

        return back()->with('success', 'Product Created Successfully.');
    }

    public function show(string $id)
    {
        $product = Product::find($id);
        return view("pages.inventory.product.show", ["product" => $product]);
    }

  public function edit(string $id)
    {
        $product = Product::find($id);
        
        // Fetch all related data for the dropdowns
        $manufacturers = Manufacturer::all();
        $uoms = Uom::all();
        $categories = productcategory::all();
        $types = producttype::all();
        $sections = section::all();
        $units = productunit::all();

        return view("pages.inventory.product.edit", compact(
            'product',
            'manufacturers',
            'uoms',
            'categories',
            'types',
            'sections',
            'units'
        ));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::find($id);
        $product->name = $request->name;
        $product->offer_price = $request->offer_price;
        $product->regular_price = $request->regular_price;
        $product->manufacturer_id = $request->manufacturer_id;
        $product->description = $request->description;
        $product->product_category_id = $request->product_category_id;
        $product->product_section_id = $request->product_section_id;
        $product->is_featured = $request->is_featured ?? 0;
        $product->star = $request->star ?? 0;
        $product->is_brand = $request->is_brand ?? 0;
        $product->offer_discount = $request->offer_discount;
        $product->uom_id = $request->uom_id;
        $product->weight = $request->weight;
        $product->barcode = $request->barcode;
        $product->product_type_id = $request->product_type_id;
        $product->product_unit_id = $request->product_unit_id;

        if (isset($request->photo)) {
            $imageName = $product->id . '.' . $request->photo->extension();
            $product->photo = $imageName;
            $request->photo->move(public_path('img/products'), $imageName);
        }

        $product->save();

        return redirect()->route("products.index")->with('success', 'Product Updated Successfully.');
    }

    public function delete($id)
    {
        $product = Product::find($id);
        return view("pages.inventory.product.delete", ["product" => $product]);
    }

    public function destroy(string $id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect()->route("products.index")->with('success', 'Product Deleted Successfully.');
    }
}