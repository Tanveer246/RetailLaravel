<?php

namespace App\Models\Purchase;
use App\Models\Purchase\Supplier;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    //
    public $timestamps = false;
    protected $guarded = []; 

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    // Relationship to Purchase Details
    public function details()
    {
        return $this->hasMany(PurchaseDetail::class, 'purchase_id');
    }
}