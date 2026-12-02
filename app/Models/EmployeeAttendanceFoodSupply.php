<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeAttendanceFoodSupply extends Model
{
    protected $table = 'b0104_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'lead_days', 'contact_name', 'min_order', 'contract_until'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
