<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use HasFactory;
class OrderItem extends Model
{
   

    protected $fillable = ['order_id', 'product_id', 'price', 'quantity','sizes', 'colors'];

    // Bir detay bir siparişe aittir
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Bir detayda bir ürün vardır
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
