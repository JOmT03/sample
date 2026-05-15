<x-app-layout>
    <div class="container mt-4">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4>Payslip</h4>
            </div>

            <div class="card-body">
                <p><strong>Employee:</strong> {{ $payroll->employee->full_name }}</p>
                <p><strong>Department:</strong> {{ $payroll->employee->department }}</p>
                <p><strong>Position:</strong> {{ $payroll->employee->position }}</p>
                <p><strong>Daily Rate:</strong> ₱{{ number_format($payroll->employee->daily_rate, 2) }}</p>

                <hr>

                <p><strong>Days Worked:</strong> {{ $payroll->days_worked }}</p>
                <p><strong>Overtime Hours:</strong> {{ $payroll->overtime_hours }}</p>
                <p><strong>Deductions:</strong> ₱{{ number_format($payroll->deductions, 2) }}</p>
                <p><strong>Gross Pay:</strong> ₱{{ number_format($payroll->gross_pay, 2) }}</p>
                <p><strong>Net Pay:</strong> ₱{{ number_format($payroll->net_pay, 2) }}</p>
                <p><strong>Payroll Date:</strong> {{ $payroll->payroll_date }}</p>

                <a href="{{ route('payrolls.index') }}" class="btn btn-secondary">Back</a>
                <button onclick="window.print()" class="btn btn-primary">Print</button>
            </div>
        </div>
    </div>
</x-app-layout>