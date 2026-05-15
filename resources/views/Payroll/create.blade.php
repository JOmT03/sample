<x-app-layout>
    <div class="container mt-4">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4>Generate Payroll</h4>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('payrolls.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Employee</label>
                        <select name="employee_id" class="form-control" required>
                            <option value="">Select Employee</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->full_name }} - ₱{{ number_format($employee->daily_rate, 2) }}/day
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Days Worked</label>
                        <input type="number" name="days_worked" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Overtime Hours</label>
                        <input type="number" name="overtime_hours" class="form-control" value="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deductions</label>
                        <input type="number" step="0.01" name="deductions" class="form-control" value="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Payroll Date</label>
                        <input type="date" name="payroll_date" class="form-control" required>
                    </div>

                    <button class="btn btn-success">Compute Payroll</button>
                    <a href="{{ route('payrolls.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>