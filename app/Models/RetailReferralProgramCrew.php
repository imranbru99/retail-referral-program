<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReferralProgramCrew extends Model
{
    protected $table = 'b0071_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hours_week', 'overtime_ok', 'crew_note', 'emergency_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
