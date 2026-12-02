<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReferralProgramParty extends Model
{
    protected $table = 'b0071_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'quantity_count', 'window_end'];

    protected $casts = ['last_visit_on' => 'date', 'window_end' => 'datetime'];
}
