<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GasModel extends Model
{
    protected $fillable = ['name', 'brand', 'weight', 'description', 'image_url'];

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
