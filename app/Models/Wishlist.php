<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    // Veritabanına kayıt yaparken izin verilen sütunlar
    protected $fillable = ['user_id', 'product_id'];
    
    // İstersen senin örneğindeki gibi şunu da kullanabilirsin (ikisi de olur):
    // protected $guarded = []; 

    // 1. Bu favori kime ait? (Kullanıcı İlişkisi)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 2. Hangi ürün favorilendi? (Ürün İlişkisi)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}