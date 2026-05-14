@extends('layouts.app')

@section('title', 'Online Transfers')
@section('header', 'Online Transfer Monitoring')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-weight: 700;">Customer Bank Transfers</h3>
        <a href="{{ route('online-transfer.create') }}" class="btn btn-primary" style="background: #0ea5e9;">
            <i class="fas fa-plus"></i> Add New Transfer
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Customer Name</th>
                    <th>Service Type</th>
                    <th>Total Amount</th>
                    <th>Cash Paid</th>
                    <th>Bank Transfer</th>
                    <th>Pending</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transfers as $transfer)
                <tr>
                    <td>{{ $transfer->transfer_date }}</td>
                    <td style="font-weight: 600;">{{ $transfer->customer_name }}</td>
                    <td>{{ $transfer->service_type }}</td>
                    <td>Rs. {{ number_format($transfer->total_amount, 2) }}</td>
                    <td>Rs. {{ number_format($transfer->cash_paid, 2) }}</td>
                    <td>Rs. {{ number_format($transfer->transfer_amount, 2) }}</td>
                    <td style="font-weight: 700; color: {{ $transfer->pending_balance > 0 ? '#ef4444' : '#166534' }}">
                        Rs. {{ number_format($transfer->pending_balance, 2) }}
                    </td>
                    <td>
                        <span class="badge {{ $transfer->status == 'Completed' ? 'badge-success' : 'badge-warning' }}">
                            {{ $transfer->status }}
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            @if($transfer->status == 'Pending')
                            <form action="{{ route('online-transfer.complete', $transfer->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn" style="padding: 0.4rem 0.6rem; background: var(--secondary); color: white; font-size: 0.75rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.4rem;" title="Mark as Complete">
                                    <i class="fas fa-check" style="font-size: 1rem;"></i> Verify
                                </button>
                            </form>
                            @endif
                            <a href="{{ route('online-transfer.edit', $transfer->id) }}" style="color: var(--primary);"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('online-transfer.destroy', $transfer->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: var(--danger); cursor: pointer;"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 2rem; color: var(--gray);">No transfer records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1.5rem;">
        {{ $transfers->links() }}
    </div>
</div>
@endsection
