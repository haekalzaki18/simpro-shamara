<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    // --- TAMBAHKAN FUNGSI INI ---
    public function items()
    {
        // Ganti 'OrderItem::class' dengan nama Model detail pesanan Anda yang sebenarnya
        return $this->hasMany(OrderItem::class); 
    }
    // ----------------------------
}