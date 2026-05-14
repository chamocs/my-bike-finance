@extends('layouts.app')

@section('title', 'Expense Management')
@section('header', 'Expense Management')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-weight: 700;">All Expense Records</h3>
        <a href="{{ route('expense.create') }}" class="btn btn-primary" style="background: var(--danger);">
            <i class="fas fa-plus"></i> Add New Expense
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Title / Description</th>
                    <th>Category</th>
                    <th>Sub-Category</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $expense)
                <tr>
                    <td>{{ $expense->date }}</td>
                    <td>{{ $expense->title }}</td>
                    <td><span class="badge badge-danger">{{ $expense->category }}</span></td>
                    <td>{{ $expense->sub_category ?? '-' }}</td>
                    <td style="font-weight: 700;">Rs. {{ number_format($expense->amount, 2) }}</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('expense.edit', $expense->id) }}" style="color: var(--primary);"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('expense.destroy', $expense->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: var(--danger); cursor: pointer;"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 2rem; color: var(--gray);">No expense records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1.5rem;">
        {{ $expenses->links() }}
    </div>
</div>
@endsection
