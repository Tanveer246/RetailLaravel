<?php

namespace App\Models\Stock;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Stock extends Model
{
    protected $table = 'stocks';

    // MUST ADD THIS: Mass Assignment Protection
    protected $fillable = [
        'product_id', 
        'qty', 
        'transaction_type_id', 
        'remark', 
        'warehouse_id'
    ];

    public static function balance() 
    {
        return DB::table('stocks as s')
            ->join('products as p', 'p.id', '=', 's.product_id')
            ->select('s.product_id', 'p.name as product_name', DB::raw('SUM(core_s.qty) as total_qty'))
            ->groupBy('s.product_id', 'p.name')
            ->havingRaw('SUM(core_s.qty) <> 0')
            ->get();
    }

        public $timestamps = false;
        
}