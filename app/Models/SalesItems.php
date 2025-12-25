<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesItems extends Model
{

    protected $fillable = [

        'invoice_no',
        'product_id',
        'unit_id',
        'price',
        'quantity',
        'total'
    ];
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function unit()
    {
        return $this->belongsTo(Units::class);
    }
}
