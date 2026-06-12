<?php

namespace App\Models\Accounts;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer\Customer;
use App\Models\Sales\Order; // Adjust path to your Order model

class MoneyReceipt extends Model
{
    protected $guarded = [];
     public $timestamps = true;

    // The Customer who made the payment
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // The specific Order this payment is for
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}

// namespace App\Models\Accounts;

// use Illuminate\Database\Eloquent\Model;
// use App\Models\Customer\Customer;
// use App\Models\Sales\Order;
// class MoneyReceipt extends Model

// {
//     // Adding 'id' isn't necessary for fillable, but everything else is spot on
//     protected $fillable = [
//         'customer_id',
//         'order_id',
//         'receipt_total',
//         'discount',
//         'vat',
//         'remark',
//         'created_at' // Keep this if you want to manually set the date
//     ];

//     public $timestamps = false;

//     // Logic Tip: Add a "boot" method to auto-set the date on creation
//     protected static function boot()
//     {
//         parent::boot();
//         static::creating(function ($model) {
//             if (!$model->created_at) {
//                 $model->created_at = now();
//             }
//         });
//     }

//     public function customer()
//     {
//         return $this->belongsTo(Customer::class);
//     }

//     public function order()
//     {
//         return $this->belongsTo(Order::class, 'order_id');
//     }
// }

?>