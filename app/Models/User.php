<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
     use LogsActivity;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'google_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
   public function wishlists()
    {
        // 'wishlists' tablosu üzerinden Product modeline bağlanıyoruz
        return $this->belongsToMany(Product::class, 'wishlists', 'user_id', 'product_id');
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'password']) // Bu alanları takip et
            ->logOnlyDirty() // Sadece değişenleri kaydet
            ->dontSubmitEmptyLogs()
            
            // DÜZELTME BURADA: 'email'i buradan sildim!
            ->logExcept([]) // Sadece şifrenin "değeri" veritabanında görünmesin (Güvenlik)
            
            ->setDescriptionForEvent(function(string $eventName) {
                // IP adresini de parantez içinde ekliyoruz
                return "Kullanıcı profili {$eventName} (IP: " . request()->ip() . ")";
            });
    }
}
