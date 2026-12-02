<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAttendanceFoodRecord extends Model
{
    protected $table = 'b0104_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'priority_band', 'channel_name', 'renewal_on'];

    protected $casts = ['renewal_on' => 'date'];
}
