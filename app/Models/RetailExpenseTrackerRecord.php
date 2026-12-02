<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailExpenseTrackerRecord extends Model
{
    protected $table = 'b0012_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'on_hand', 'location_name', 'handler_name'];

    protected $casts = [];
}
