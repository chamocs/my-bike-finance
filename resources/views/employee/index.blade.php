@extends('layouts.app')

@section('title', 'Employee Management')
@section('header', 'Employee Management')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-weight: 700;">All Employees</h3>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('salary.index') }}" class="btn" style="background: var(--primary); color: white;">
                <i class="fas fa-money-check-alt"></i> View Salaries
            </a>
            <a href="{{ route('employee.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Add Employee
            </a>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Daily Salary</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $employee)
                <tr>
                    <td style="font-weight: 600;">{{ $employee->name }}</td>
                    <td>Rs. {{ number_format($employee->daily_salary, 2) }}</td>
                    <td><span class="badge {{ $employee->status == 'Active' ? 'badge-success' : 'badge-danger' }}">{{ $employee->status }}</span></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('employee.edit', $employee->id) }}" style="color: var(--primary);"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('employee.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: var(--danger); cursor: pointer;"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 2rem; color: var(--gray);">No employees found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
