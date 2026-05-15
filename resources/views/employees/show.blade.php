<x-app-layout>
    <div class="container mt-4">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h4>Employee Details</h4>
            </div>

            <div class="card-body">
                <p><strong>Employee ID:</strong> {{ $employee->employee_id }}</p>
                <p><strong>Name:</strong> {{ $employee->full_name }}</p>
                <p><strong>Department:</strong> {{ $employee->department }}</p>
                <p><strong>Position:</strong> {{ $employee->position }}</p>
                <p><strong>Daily Rate:</strong> ₱{{ number_format($employee->daily_rate, 2) }}</p>
                <p><strong>Contact:</strong> {{ $employee->contact_number }}</p>

                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
</x-app-layout>