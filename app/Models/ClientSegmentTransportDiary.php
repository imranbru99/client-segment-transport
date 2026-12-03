<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSegmentTransportDiary extends Model
{
    protected $table = 'b0491_diary';

    protected $fillable = ['entry_title', 'happened_on', 'witness_name', 'minutes_spent', 'cost_impact', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2'];
}
