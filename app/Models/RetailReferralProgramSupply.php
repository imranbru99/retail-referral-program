<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReferralProgramSupply extends Model
{
    protected $table = 'b0071_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'quality_ok', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = ['quality_ok' => 'boolean'];
}
