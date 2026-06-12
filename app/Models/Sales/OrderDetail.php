<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;
use App\Models\Inventory\Product;

class OrderDetail extends Model
{
    protected $table = 'order_details'; // Based on your SQL logs
      public $timestamps = false;
    protected $guarded = [];


    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}