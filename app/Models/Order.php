<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use HasFactory;
class Order extends Model
{
   
use LogsActivity;
   protected $fillable = [
    'user_id', 'order_no', 'total_price', 'coupon_code', 'discount_amount',
    'shipping_cost', 'payment_method', 'status', 'name', 'phone', 'address', 'city', 'country_id', 'email'
];

    // Bir siparişin çok detayı olur
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

     public function country()
    {
        return $this->belongsTo(\App\Models\Country::class);
    }
   public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'payment_status', 'shipping_address'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            // Sadece güncelleme (updated) olaylarını otomatik logla, create'i biz elle yapacağız
            ->setDescriptionForEvent(fn(string $eventName) => "Sipariş {$eventName}"); 
    }
}
