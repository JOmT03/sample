<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with('employee')->latest()->get();

        return view('payrolls.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = Employee::all();

        return view('payrolls.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'days_worked' => 'required|numeric|min:1',
            'overtime_hours' => 'required|numeric|min:0',
            'deductions' => 'required|numeric|min:0',
            'payroll_date' => 'required|date',
        ]);

        $employee = Employee::findOrFail($request->employee_id);

        $overtimePay = $request->overtime_hours * 100;

        $grossPay = ($employee->daily_rate * $request->days_worked) + $overtimePay;

        $netPay = $grossPay - $request->deductions;

        Payroll::create([
            'employee_id' => $request->employee_id,
            'days_worked' => $request->days_worked,
            'overtime_hours' => $request->overtime_hours,
            'deductions' => $request->deductions,
            'gross_pay' => $grossPay,
            'net_pay' => $netPay,
            'payroll_date' => $request->payroll_date,
        ]);

        return redirect()->route('payrolls.index')
            ->with('success', 'Payroll generated successfully.');
    }

    public function show(Payroll $payroll)
    {
        $payroll->load('employee');

        return view('payrolls.show', compact('payroll'));
    }
}