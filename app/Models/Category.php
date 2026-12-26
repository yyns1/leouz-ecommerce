<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
 use HasFactory;
class Category extends Model
{
 
   
    // Veritabanına yazılmasına izin verdiğimiz alanlar
    protected $fillable = ['name','image','show_in_menu','parent_id','is_active','banner_image',];
    // Bir kategorinin birden fazla ürünü olabilir
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function parent() {
        return $this->belongsTo(Category::class, 'parent_id');
    }
    public function children() {
        return $this->hasMany(Category::class, 'parent_id');
    }
}
