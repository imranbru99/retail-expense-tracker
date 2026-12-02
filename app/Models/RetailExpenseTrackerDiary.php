<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailExpenseTrackerDiary extends Model
{
    protected $table = 'b0012_diary';

    protected $fillable = ['entry_title', 'happened_on', 'closed_flag', 'witness_name', 'attachment_ref', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
