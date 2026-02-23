<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = ['sku_id','location_id','qty'];

    public function sku()
    {
        return $this->belongsTo(Sku::class,'sku_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class,'location_id');
    }
}