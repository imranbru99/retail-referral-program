<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReferralProgramDiary extends Model
{
    protected $table = 'b0071_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'severity', 'next_step', 'diary_note'];

    protected $casts = [];
}
