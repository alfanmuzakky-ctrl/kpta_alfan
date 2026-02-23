<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InboundDetail extends Model
{
    protected $fillable = [
        'inbound_id','sku_id','qty','received_qty','status'
    ];

    public function inbound()
    {
        return $this->belongsTo(Inbound::class,'inbound_id');
    }

    public function sku()
    {
        return $this->belongsTo(Sku::class,'sku_id');
    }
}
