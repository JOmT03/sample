<x-app-layout>
    <div class="container mt-4">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <div class="d-flex justify-content-between mb-3">
            <h2>Payroll Records</h2>
            <a href="{{ route('payrolls.create') }}" class="btn btn-primary">Generate Payroll</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Employee</th>
                    <th>Days Worked</th>
                    <th>Overtime Hours</th>
                    <th>Deductions</th>
                    <th>Gross Pay</th>
                    <th>Net Pay</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($payrolls as $payroll)
                    <tr>
                        <td>{{ $payroll->employee->full_name }}</td>
                        <td>{{ $payroll->days_worked }}</td>
                        <td>{{ $payroll->overtime_hours }}</td>
                        <td>₱{{ number_format($payroll->deductions, 2) }}</td>
                        <td>₱{{ number_format($payroll->gross_pay, 2) }}</td>
                        <td>₱{{ number_format($payroll->net_pay, 2) }}</td>
                        <td>{{ $payroll->payroll_date }}</td>
                        <td>
                            <a href="{{ route('payrolls.show', $payroll->id) }}" class="btn btn-info btn-sm">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No payroll records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>