@extends('layouts.app')

@section('title', 'Loan Management')
@section('header', 'Loan Management')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-weight: 700;">Loans Taken From Others</h3>
        <a href="{{ route('loan.create') }}" class="btn btn-primary" style="background: #f59e0b;">
            <i class="fas fa-plus"></i> Add New Loan
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Borrow Date</th>
                    <th>Person Name</th>
                    <th>Amount</th>
                    <th>Interest</th>
                    <th>Paid Amount</th>
                    <th>Remaining</th>
                    <th>Return Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                <tr>
                    <td>{{ $loan->borrow_date }}</td>
                    <td style="font-weight: 600;">{{ $loan->person_name }}</td>
                    <td>Rs. {{ number_format($loan->amount, 2) }}</td>
                    <td>{{ $loan->interest_rate }}%</td>
                    <td>Rs. {{ number_format($loan->paid_amount, 2) }}</td>
                    <td style="font-weight: 700; color: {{ $loan->remaining_balance > 0 ? '#ef4444' : '#166534' }}">
                        Rs. {{ number_format($loan->remaining_balance, 2) }}
                    </td>
                    <td>{{ $loan->return_date ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $loan->remaining_balance <= 0 ? 'badge-success' : 'badge-warning' }}">
                            {{ $loan->remaining_balance <= 0 ? 'Paid' : 'Active' }}
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            @if($loan->remaining_balance > 0)
                            <form action="{{ route('loan.pay-full', $loan->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn" style="padding: 0.4rem 0.6rem; background: var(--secondary); color: white; font-size: 0.75rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.4rem;" title="Mark as Fully Paid">
                                    <i class="fas fa-check" style="font-size: 1rem;"></i> Full Pay
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('loan.edit', $loan->id) }}" style="color: var(--primary);"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('loan.destroy', $loan->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: var(--danger); cursor: pointer;"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 2rem; color: var(--gray);">No loan records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1.5rem;">
        {{ $loans->links() }}
    </div>
</div>
@endsection
