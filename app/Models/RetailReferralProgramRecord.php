<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReferralProgramRecord extends Model
{
    protected $table = 'b0071_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'reference_code', 'opened_on', 'external_ref'];

    protected $casts = ['opened_on' => 'date'];
}
