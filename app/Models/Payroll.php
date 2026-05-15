<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable =[
            'employee_id',
            'days_worked',
            'overtime_wokred',
            'deductions',
            'gross_pay',
            'net_pay',
            'payroll_date'
    ];
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }


}
