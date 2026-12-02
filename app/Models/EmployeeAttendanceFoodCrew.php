<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAttendanceFoodCrew extends Model
{
    protected $table = 'b0104_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'station_name', 'skill_name', 'review_on', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'review_on' => 'date'];
}
