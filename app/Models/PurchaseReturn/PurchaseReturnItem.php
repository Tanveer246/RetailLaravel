<?php

namespace App\Models\PurchaseReturn;

use Illuminate\Database\Eloquent\Model;
use App\Models\Inventory\Product; // Adjust namespace if different

class PurchaseReturnItem extends Model
{
    protected $table = 'purchase_return_items';
    protected $guarded = [];
    public $timestamps = false;

    /**
     * Get the parent return record.
     */
    public function purchaseReturn()
    {
        return $this->belongsTo(PurchaseReturn::class, 'purchase_return_id');
    }

    /**
     * Get the product details for this item.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}