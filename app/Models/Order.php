<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Production;
class Order extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->status)) {
                $order->status = 'pending';
            }
        });
    }

    public function productions()
    {
        return $this->hasMany(Production::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
