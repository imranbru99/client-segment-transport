<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSegmentTransportParty extends Model
{
    protected $table = 'b0491_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'priority_band', 'handler_name', 'condition_note'];

    protected $casts = ['credit_ok' => 'boolean'];
}
