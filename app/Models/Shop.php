<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'image_url',
        'city',
        'neighborhood',
        'address',
        'phone',
        'latitude',
        'longitude',
        'is_active',
        'is_premium',
        'description'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
