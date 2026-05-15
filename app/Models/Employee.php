<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'employee_id',
        'full_name',
        'department',
        'position',
        'daily_rate',
        'contact_number',
    ];
    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }


}
