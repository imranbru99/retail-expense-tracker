<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailExpenseTrackerParty extends Model
{
    protected $table = 'b0012_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'lifetime_spend', 'reference_code', 'balance_due'];

    protected $casts = ['lifetime_spend' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
