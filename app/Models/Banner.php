<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
     // İŞTE EKSİK OLAN KISIM BURASI (İzin verilen sütunlar)
    protected $fillable = [
        
       
        'image',
        'title',
        'type',
       
    ];
}
