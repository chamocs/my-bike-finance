@extends('layouts.app')

@section('title', 'Process Salary')
@section('header', 'Process Salary Payment')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('salary.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Employee</label>
                <select name="employee_id" id="employee_id" class="form-control" required>
                    <option value="">Select Employee</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" data-rate="{{ $employee->daily_salary }}">{{ $employee->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label class="form-label">Month</label>
                    <select name="month" class="form-control">
                        @for($m=1; $m<=12; $m++)
                            <option value="{{ $m }}" {{ date('n') == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                        @endfor
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Year</label>
                    <input type="number" name="year" class="form-control" value="{{ date('Y') }}">
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Working Days</label>
                <input type="number" name="working_days" id="working_days" class="form-control" placeholder="0" required>
            </div>
            <div class="form-group">
                <label class="form-label">Daily Rate (Rs.)</label>
                <input type="number" id="daily_rate" class="form-control" readonly style="background: #f1f5f9;">
            </div>
            <div class="form-group">
                <label class="form-label">Total Salary (Rs.)</label>
                <input type="number" name="total_salary" id="total_salary" class="form-control" placeholder="0.00" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Paid Status</label>
            <select name="paid_status" class="form-control">
                <option value="Paid">Paid</option>
                <option value="Pending">Pending</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Save Payment</button>
            <a href="{{ route('salary.index') }}" class="btn" style="background: #e2e8f0; color: var(--dark);">Cancel</a>
        </div>
    </form>
</div>

@section('scripts')
<script>
    const employeeSelect = document.getElementById('employee_id');
    const workingDaysInput = document.getElementById('working_days');
    const dailyRateInput = document.getElementById('daily_rate');
    const totalSalaryInput = document.getElementById('total_salary');

    employeeSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const rate = selectedOption.getAttribute('data-rate') || 0;
        dailyRateInput.value = rate;
        calculateTotal();
    });

    workingDaysInput.addEventListener('input', calculateTotal);

    function calculateTotal() {
        const days = parseFloat(workingDaysInput.value) || 0;
        const rate = parseFloat(dailyRateInput.value) || 0;
        totalSalaryInput.value = (days * rate).toFixed(2);
    }
</script>
@endsection
@endsection
