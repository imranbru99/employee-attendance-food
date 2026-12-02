<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAttendanceFoodCash extends Model
{
    protected $table = 'b0104_cash';

    protected $fillable = ['money_title', 'due_on', 'paid_amount', 'method_name', 'reference_code', 'money_note'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
