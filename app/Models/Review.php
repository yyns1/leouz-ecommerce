<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'rating', 'comment', 'image', 'parent_id'];

    // 1. BU YORUMU YAZAN KİM? (Bu olmazsa 'Silinmiş Kullanıcı' yazar)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 2. BU YORUMUN YANITLARI NELER? (Threading için)
    public function replies()
    {
        return $this->hasMany(Review::class, 'parent_id');
    }
    
    // Opsiyonel: Yorum hangi ürüne ait?
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}