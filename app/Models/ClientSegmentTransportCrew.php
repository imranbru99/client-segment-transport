<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientSegmentTransportCrew extends Model
{
    protected $table = 'b0491_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'active_crew', 'skill_name', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
