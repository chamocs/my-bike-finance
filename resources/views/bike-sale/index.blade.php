@extends('layouts.app')

@section('title', 'Bike Sale Management')
@section('header', 'Bike Sale Management')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h3 style="font-weight: 700;">Inventory & Sales</h3>
        <a href="{{ route('bike-sale.create') }}" class="btn btn-primary" style="background: #10b981;">
            <i class="fas fa-plus"></i> Add New Bike
        </a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Bike Name</th>
                    <th>Model</th>
                    <th>Number Plate</th>
                    <th>Purchase Price</th>
                    <th>Total Cost</th>
                    <th>Status</th>
                    <th>Sale Price</th>
                    <th>Profit/Loss</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                @php
                    $totalCost = $sale->purchase_price + $sale->parts_cost + $sale->paint_cost + $sale->service_charge + $sale->broker_payment;
                    $profitLoss = $sale->sale_price ? ($sale->sale_price - $totalCost) : 0;
                @endphp
                <tr>
                    <td style="font-weight: 600;">{{ $sale->bike_name }}</td>
                    <td>{{ $sale->model }}</td>
                    <td>{{ $sale->number_plate }}</td>
                    <td>Rs. {{ number_format($sale->purchase_price, 2) }}</td>
                    <td>Rs. {{ number_format($totalCost, 2) }}</td>
                    <td>
                        <span class="badge {{ $sale->status == 'Sold' ? 'badge-success' : 'badge-warning' }}">
                            {{ $sale->status }}
                        </span>
                    </td>
                    <td>{{ $sale->sale_price ? 'Rs. ' . number_format($sale->sale_price, 2) : '-' }}</td>
                    <td style="font-weight: 700; color: {{ $profitLoss >= 0 ? '#166534' : '#991b1b' }}">
                        {{ $sale->sale_price ? 'Rs. ' . number_format($profitLoss, 2) : '-' }}
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="{{ route('bike-sale.edit', $sale->id) }}" style="color: var(--primary);"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('bike-sale.destroy', $sale->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: var(--danger); cursor: pointer;"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 2rem; color: var(--gray);">No bike records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1.5rem;">
        {{ $sales->links() }}
    </div>
</div>
@endsection
