<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sku extends Model
{
    protected $primaryKey = 'sku_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['sku_id','name','description','unit'];

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class,'supplier_sku','sku_id','supplier_id');
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class,'sku_id');
    }
}
