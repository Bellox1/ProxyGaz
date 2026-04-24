<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = ['shop_id', 'gas_model_id', 'price', 'quantity', 'last_update'];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function gasModel()
    {
        return $this->belongsTo(GasModel::class);
    }
}
