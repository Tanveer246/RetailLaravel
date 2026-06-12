<?php

namespace App\Models\PurchaseReturn;

use Illuminate\Database\Eloquent\Model;
use App\Models\Purchase\Supplier;
use App\Models\Purchase\Purchase;

class PurchaseReturn extends Model
{
    protected $table = 'purchase_returns';
    
    // Using guarded = [] as per your Purchase model style
    protected $guarded = []; 
    public $timestamps = false;

    /**
     * Get the supplier associated with the return.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * Link back to the original Purchase invoice.
     */
    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }

    /**
     * Get the items/products included in this return.
     */
    public function items()
    {
        return $this->hasMany(PurchaseReturnItem::class, 'purchase_return_id');
    }
}