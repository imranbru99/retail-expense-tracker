<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailExpenseTrackerSupply extends Model
{
    protected $table = 'b0012_supply';

    protected $fillable = ['supplier_name', 'item_name', 'lead_days', 'preferred', 'contact_name', 'supply_note'];

    protected $casts = ['preferred' => 'boolean'];
}
