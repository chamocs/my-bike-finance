@extends('layouts.app')

@section('title', 'Salary Management')
@section('header', 'Salary Management')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-weight: 700;">Salary Payments</h3>
        <a href="{{ route('salary.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Process Salary
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Month/Year</th>
                    <th>Employee</th>
                    <th>Working Days</th>
                    <th>Daily Rate</th>
                    <th>Total Salary</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($salaries as $salary)
                <tr>
                    <td>{{ $salary->month }}/{{ $salary->year }}</td>
                    <td style="font-weight: 600;">{{ $salary->employee->name }}</td>
                    <td>{{ $salary->working_days }}</td>
                    <td>Rs. {{ number_format($salary->employee->daily_salary, 2) }}</td>
                    <td style="font-weight: 700;">Rs. {{ number_format($salary->total_salary, 2) }}</td>
                    <td><span class="badge {{ $salary->paid_status == 'Paid' ? 'badge-success' : 'badge-warning' }}">{{ $salary->paid_status }}</span></td>
                    <td>
                        <form action="{{ route('salary.destroy', $salary->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: var(--danger); cursor: pointer;"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 2rem; color: var(--gray);">No salary records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
