<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAttendanceFoodDiary extends Model
{
    protected $table = 'b0104_diary';

    protected $fillable = ['entry_title', 'location_name', 'closed_flag', 'minutes_spent', 'cost_impact', 'next_step'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
