<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSegmentTransportSupply extends Model
{
    protected $table = 'b0491_supply';

    protected $fillable = ['supplier_name', 'item_name', 'next_delivery', 'min_order', 'quality_ok', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
