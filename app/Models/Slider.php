<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    // İŞTE EKSİK OLAN KISIM BURASI (İzin verilen sütunlar)
    protected $fillable = [
        'title',
        'subtitle',
        'image',
        'link',
        'order',
        'status',
        'position', 'category_id'
    ];
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}