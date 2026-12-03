<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSegmentTransportRecord extends Model
{
    protected $table = 'b0491_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'due_on', 'quantity_count', 'window_end'];

    protected $casts = ['delivered' => 'boolean', 'due_on' => 'date', 'window_end' => 'datetime'];
}
