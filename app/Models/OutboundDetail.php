<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutboundDetail extends Model
{
    protected $fillable = [
        'outbound_id','sku_id','qty',
        'allocated_qty','picked_qty','shipped_qty','status'
    ];

    public function outbound()
    {
        return $this->belongsTo(Outbound::class,'outbound_id');
    }

    public function sku()
    {
        return $this->belongsTo(Sku::class,'sku_id');
    }
}
