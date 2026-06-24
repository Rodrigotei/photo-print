<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'cakto_payment_id', 
        'product_id', 
        'cakto_ref_id',
        'payment_method', 
        'amount', 
        'status', 
        'pix_code',
        'payload', 
        'paid_at'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
