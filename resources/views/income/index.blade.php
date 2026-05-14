@extends('layouts.app')

@section('title', 'Income Management')
@section('header', 'Income Management')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-weight: 700;">All Income Records</h3>
        <a href="{{ route('income.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Income
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Title / Description</th>
                    <th>Category</th>
                    <th>Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($incomes as $income)
                <tr>
                    <td>{{ $income->date }}</td>
                    <td>
                        {{ $income->title }}
                        @if($income->category == 'Bike Sale Income')
                            <div style="font-size: 0.75rem; color: var(--gray);">
                                Bike: {{ $income->bike_name }} | Buyer: {{ $income->buyer_name }}
                            </div>
                        @endif
                    </td>
                    <td><span class="badge badge-success">{{ $income->category }}</span></td>
                    <td style="font-weight: 700;">Rs. {{ number_format($income->amount, 2) }}</td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('income.edit', $income->id) }}" style="color: var(--primary);"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('income.destroy', $income->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: var(--danger); cursor: pointer;"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 2rem; color: var(--gray);">No income records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1.5rem;">
        {{ $incomes->links() }}
    </div>
</div>
@endsection
