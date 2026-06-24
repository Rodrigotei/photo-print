<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'document',
        'unique_id',
        'customer_name',
        'email',
        'phone',
        'address',
        'plan_id',
        'status',
        'notes',
        'paid_at',
    ];
    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function images()
    {
        return $this->hasMany(OrderImage::class);
    }
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
