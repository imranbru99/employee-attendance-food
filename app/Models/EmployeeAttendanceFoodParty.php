<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAttendanceFoodParty extends Model
{
    protected $table = 'b0104_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'city_name', 'credit_ok'];

    protected $casts = ['credit_ok' => 'boolean'];
}
