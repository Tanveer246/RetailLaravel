<?php

namespace App\Models\Purchase;
use App\Models\Inventory\Product;

use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    //
    public $timestamps = false;
    protected $guarded = []; 

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}