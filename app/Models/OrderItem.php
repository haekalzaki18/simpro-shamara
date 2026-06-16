<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'menu',
        'jumlah_porsi',
        'detail_menu',
        'materials_used',
    ];

    protected $casts = [
        'materials_used' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}