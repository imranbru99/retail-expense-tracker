<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailExpenseTrackerCash extends Model
{
    protected $table = 'b0012_cash';

    protected $fillable = ['money_title', 'payer_name', 'due_on', 'method_name', 'approved_flag', 'money_note'];

    protected $casts = ['due_on' => 'date', 'approved_flag' => 'boolean'];
}
