<?php

namespace App\Models;
use HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;


class Product extends Model
{
        use LogsActivity;
      use  SoftDeletes;
    // 1. Veritabanına yazılmasına izin verilen alanlar
    protected $fillable = [
        'category_id', // Hangi kategoriye ait olduğu
        'name',        // Ürün adı
        'description', // Açıklama
        'price',       // Fiyat
        'image'  ,      // Resim yolu (örn: uploads/resim1.jpg)
        'is_featured', 
        'second_image',
        'is_popular',
        'sizes', 
        'colors',
        'is_active',
        'slug',
        'video',
        'brand_id'
    ];

    // 2. İlişki Tanımı: "Her ürün bir kategoriye aittir"
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    // Ürüne ait yorumlar
    public function reviews()
    {
        return $this->hasMany(Review::class)->latest(); // En yeni en üstte
    }
    // Ürünün Galeri Resimleri (Ana ve Hover resmi HARİÇ diğerleri)
public function images()
{
    return $this->hasMany(ProductImage::class);
}
public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll() // Tüm alanları takip et
            ->logOnlyDirty() // Sadece değişen veriyi kaydet (Veritabanını şişirmemek için önemli)
            ->dontSubmitEmptyLogs() // Değişiklik yoksa boşuna kayıt atma
            ->setDescriptionForEvent(fn(string $eventName) => "Ürün {$eventName}"); // "Ürün created" veya "Ürün updated" yazar
    }

public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    
}

