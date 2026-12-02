<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailExpenseTrackerCrew extends Model
{
    protected $table = 'b0012_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'hours_week', 'overtime_ok', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
