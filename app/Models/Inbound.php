<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inbound extends Model
{
    protected $primaryKey = 'inbound_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['inbound_id','supplier_id','date','status','reference_no','notes'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class,'supplier_id');
    }

    public function details()
    {
        return $this->hasMany(InboundDetail::class,'inbound_id');
    }
}