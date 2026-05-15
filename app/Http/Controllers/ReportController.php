<?php

namespace App\Http\Controllers;

use App\Models\Payroll;

class ReportController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with('employee')->latest()->get();

        return view('reports.index', compact('payrolls'));
    }

    public function exportCsv()
    {
        $payrolls = Payroll::with('employee')->get();

        $filename = 'payroll_report.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
        ];

        $callback = function () use ($payrolls) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Employee Name',
                'Days Worked',
                'Overtime Hours',
                'Deductions',
                'Gross Pay',
                'Net Pay',
                'Payroll Date',
            ]);

            foreach ($payrolls as $payroll) {
                fputcsv($file, [
                    $payroll->employee->full_name,
                    $payroll->days_worked,
                    $payroll->overtime_hours,
                    $payroll->deductions,
                    $payroll->gross_pay,
                    $payroll->net_pay,
                    $payroll->payroll_date,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}