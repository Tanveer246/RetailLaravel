<?php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stock\Stock;

class StockController extends Controller
{
    public function index()
{
    // Calling the static method from the Model
    $stocks = \App\Models\Stock\Stock::balance(); 

    return view("pages.stock.index", ["stocks" => $stocks]);
}

    public function show(string $id)
    {
        $stock = Stock::find($id);
        return view("pages.stock.show", ["stock" => $stock]);
    }
}