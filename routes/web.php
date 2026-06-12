<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Inventory\ProductController;
use App\Http\Controllers\Purchase\SupplierController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Stock\StockController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\System\UserController;
use App\Http\Controllers\Sales\SalesOrderController;
use App\Http\Controllers\Purchase\PurchaseController;
use App\Http\Controllers\Accounts\MoneyReceiptController;
use App\Http\Controllers\PurchaseReturn\PurchaseReturnController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view("pages.system.login");
    });

    Route::get("/login", function () {
        return view('pages.system.login');
    })->name('login');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Private Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Products
    Route::get("products/{id}/delete", [ProductController::class, 'delete']);
    Route::resource("products", ProductController::class);

    // Suppliers
    Route::get("suppliers/{id}/delete", [SupplierController::class, 'delete']);
    Route::resource("suppliers", SupplierController::class);

    // Customers
    Route::get("customers/{id}/delete", [CustomerController::class, 'delete']);
    Route::resource("customers", CustomerController::class);

    // Stocks
    Route::resource("stocks", StockController::class);

    // Users
    Route::get("users/{id}/delete", [UserController::class, "delete"]);
    Route::resource("users", UserController::class);

        Route::get("sales/orders/{id}/delete", [SalesOrderController::class, "delete"]);
    Route::resource("sales/orders", SalesOrderController::class);

   
Route::get("purchases/{id}/delete", [PurchaseController::class, 'delete']);
Route::resource("purchases", PurchaseController::class);

Route::get("purchasereturns/{id}/delete", [PurchaseReturnController::class, 'delete']);
Route::resource("purchasereturns", PurchaseReturnController::class);

Route::resource('mr', MoneyReceiptController::class);
});