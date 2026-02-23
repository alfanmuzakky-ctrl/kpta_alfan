<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $primaryKey = 'supplier_id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['supplier_id','name','phone','email','address'];

    public function skus()
    {
        return $this->belongsToMany(Sku::class,'supplier_sku','supplier_id','sku_id');
    }

    public function inbounds()
    {
        return $this->hasMany(Inbound::class,'supplier_id');
    }
}
