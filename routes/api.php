<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\http\Controllers\Api\Inventory\ProductController;
use App\http\Controllers\Api\Sales\SalesOrderController;
use App\Http\Controllers\Api\Sales\CustomerController;
use App\Http\Controllers\Api\Purchase\PurchaseController;
// use App\Http\Controllers\Api\Purchase\SupplierController;
use App\Http\Controllers\Api\PurchaseReturn\PurchaseReturnController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//Route::post('/customers/{id}',[CustomerController::class,'update']);

// Route::apiResources([
//     'products' => ProductController::class,
//     'productsections'=>ProductSectionController::class,
//     'customers'=>CustomerController::class,
//     'invoices'=>InvoiceController::class,
//     'orders'=> OrderController::class
// ]);

//Report
//Route::get('countInvoices',[InvoiceController::class,'totalInvoice']);


 Route::apiResources([     
    'products' => ProductController::class,
    "orders"=>SalesOrderController::class,
    "customers"=>CustomerController::class,
    'purchases'=> PurchaseController::class,
    // 'suppliers'=> SupplierController::class,
    'purchasereturns'=> PurchaseReturnController::class,


 ]);



//Route::get('products/index',[ProductController::class,'index']);
