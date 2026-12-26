<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = ['name', 'code', 'phone_code', 'is_active', 'order'];

    public function cities()
    {
        return $this->hasMany(City::class)->where('is_active', 1)->orderBy('order');
    }

    public function allCities()
    {
        return $this->hasMany(City::class)->orderBy('order');
    }
}