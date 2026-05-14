@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Dashboard Overview')

@section('content')
<div class="stats-grid">
    <div class="stat-card" style="--primary: #4f46e5;">
        <span class="stat-label">Total Income</span>
        <span class="stat-value">Rs. {{ number_format($totalIncome, 2) }}</span>
        <i class="fas fa-arrow-up stat-icon" style="color: #4f46e5;"></i>
    </div>
    <div class="stat-card" style="--primary: #ef4444;">
        <span class="stat-label">Total Expenses</span>
        <span class="stat-value">Rs. {{ number_format($totalExpenses, 2) }}</span>
        <i class="fas fa-arrow-down stat-icon" style="color: #ef4444;"></i>
    </div>
    <div class="stat-card" style="--primary: #10b981;">
        <span class="stat-label">Monthly Profit</span>
        <span class="stat-value">Rs. {{ number_format($monthlyProfit, 2) }}</span>
        <i class="fas fa-chart-line stat-icon" style="color: #10b981;"></i>
    </div>
    <div class="stat-card" style="--primary: #f59e0b;">
        <span class="stat-label">Pending Loans</span>
        <span class="stat-value">Rs. {{ number_format($pendingLoans, 2) }}</span>
        <i class="fas fa-hand-holding-usd stat-icon" style="color: #f59e0b;"></i>
    </div>
    <div class="stat-card" style="--primary: #0ea5e9;">
        <span class="stat-label">Pending Finance</span>
        <span class="stat-value">Rs. {{ number_format($pendingFinance, 2) }}</span>
        <i class="fas fa-file-invoice-dollar stat-icon" style="color: #0ea5e9;"></i>
    </div>
    <div class="stat-card" style="--primary: #6366f1;">
        <span class="stat-label">Today's Expenses</span>
        <span class="stat-value">Rs. {{ number_format($todayExpenses, 2) }}</span>
        <i class="fas fa-calendar-day stat-icon" style="color: #6366f1;"></i>
    </div>
    <div class="stat-card" style="--primary: #8b5cf6;">
        <span class="stat-label">Bike Sales</span>
        <span class="stat-value">{{ $bikeSalesCount }} Bikes</span>
        <i class="fas fa-motorcycle stat-icon" style="color: #8b5cf6;"></i>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
    <div class="card">
        <h3 style="margin-bottom: 1.5rem;">Utility & Fixed Costs</h3>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <div style="display: flex; justify-content: space-between; padding: 1rem; background: #f8fafc; border-radius: 0.75rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-home" style="color: #6366f1;"></i>
                    <span style="font-weight: 500;">Rent Due</span>
                </div>
                <span style="font-weight: 700; color: #ef4444;">Rs. {{ number_format($rentDue, 2) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 1rem; background: #f8fafc; border-radius: 0.75rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-bolt" style="color: #f59e0b;"></i>
                    <span style="font-weight: 500;">Electricity Bills</span>
                </div>
                <span style="font-weight: 700; color: #ef4444;">Rs. {{ number_format($electricityBills, 2) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 1rem; background: #f8fafc; border-radius: 0.75rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <i class="fas fa-tint" style="color: #0ea5e9;"></i>
                    <span style="font-weight: 500;">Water Bills</span>
                </div>
                <span style="font-weight: 700; color: #ef4444;">Rs. {{ number_format($waterBills, 2) }}</span>
            </div>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-bottom: 1.5rem;">Quick Actions</h3>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <a href="{{ route('income.create') }}" class="btn btn-primary" style="justify-content: center;">
                <i class="fas fa-plus"></i> Add Income
            </a>
            <a href="{{ route('expense.create') }}" class="btn btn-primary" style="justify-content: center; background: #ef4444;">
                <i class="fas fa-plus"></i> Add Expense
            </a>
            <a href="{{ route('bike-sale.create') }}" class="btn btn-primary" style="justify-content: center; background: #10b981;">
                <i class="fas fa-plus"></i> New Bike Sale
            </a>
            <a href="{{ route('loan.create') }}" class="btn btn-primary" style="justify-content: center; background: #f59e0b;">
                <i class="fas fa-plus"></i> New Loan
            </a>
        </div>
    </div>
</div>
@endsection
