<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    protected $fillable = [
        'invoice_no',
        'customer_name',
        'sale_date',
        'total_amount',
        'quantity'
    ];
}
