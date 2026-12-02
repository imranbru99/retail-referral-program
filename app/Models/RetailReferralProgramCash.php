<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReferralProgramCash extends Model
{
    protected $table = 'b0071_cash';

    protected $fillable = ['money_title', 'issued_on', 'tax_amount', 'money_state', 'reference_code', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2'];
}
