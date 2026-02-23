<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Outbound extends Model
{
    protected $primaryKey = 'outbound_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'outbound_id','customer_id','date','status','reference_no','notes'
    ];

    public function details()
    {
        return $this->hasMany(OutboundDetail::class,'outbound_id');
    }
}
