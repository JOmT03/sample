<x-app-layout>
    <div class="container mt-4">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <div class="card shadow">
            <div class="card-header bg-warning">
                <h4>Edit Employee</h4>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('employees.update', $employee->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Employee ID</label>
                        <input type="text" name="employee_id" value="{{ $employee->employee_id }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="full_name" value="{{ $employee->full_name }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Department</label>
                        <input type="text" name="department" value="{{ $employee->department }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Position</label>
                        <input type="text" name="position" value="{{ $employee->position }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Daily Rate</label>
                        <input type="number" step="0.01" name="daily_rate" value="{{ $employee->daily_rate }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Contact Number</label>
                        <input type="text" name="contact_number" value="{{ $employee->contact_number }}" class="form-control">
                    </div>

                    <button class="btn btn-primary">Update Employee</button>
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>