<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer\Customer;
use App\Models\Accounts\MoneyReceipt;
use App\Models\Sales\OrderDetail;

class Order extends Model
{
    protected $table = 'orders';
    public $timestamps = false;
    protected $guarded = [];

    public function details()
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    // Add this: An order has one money receipt
    public function receipt()
    {
        return $this->hasOne(MoneyReceipt::class, 'order_id');
    }
}
?>