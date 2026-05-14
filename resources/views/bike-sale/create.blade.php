@extends('layouts.app')

@section('title', 'Add New Bike')
@section('header', 'Register New Bike')

@section('content')
<div class="card">
    <form action="{{ route('bike-sale.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
            <div class="form-group">
                <label class="form-label">Bike Name</label>
                <input type="text" name="bike_name" class="form-control" placeholder="e.g. Bajaj Pulsar 150" required>
            </div>
            <div class="form-group">
                <label class="form-label">Model</label>
                <input type="text" name="model" class="form-control" placeholder="e.g. 2022">
            </div>
            <div class="form-group">
                <label class="form-label">Number Plate</label>
                <input type="text" name="number_plate" class="form-control" placeholder="e.g. CP-BCX-1234">
            </div>
        </div>

        <h4 style="margin-bottom: 1.5rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 0.5rem;">Purchase & Maintenance Costs</h4>
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Purchase Price (Rs.)</label>
                <input type="number" name="purchase_price" class="form-control" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label class="form-label">Parts Cost (Rs.)</label>
                <input type="number" name="parts_cost" class="form-control" value="0.00">
            </div>
            <div class="form-group">
                <label class="form-label">Paint Cost (Rs.)</label>
                <input type="number" name="paint_cost" class="form-control" value="0.00">
            </div>
            <div class="form-group">
                <label class="form-label">Service Charge (Rs.)</label>
                <input type="number" name="service_charge" class="form-control" value="0.00">
            </div>
            <div class="form-group">
                <label class="form-label">Broker Payment (Rs.)</label>
                <input type="number" name="broker_payment" class="form-control" value="0.00">
            </div>
        </div>

        <h4 style="margin-bottom: 1.5rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 0.5rem; margin-top: 1rem;">Finance Details (If Applicable)</h4>
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Finance Date</label>
                <input type="date" name="finance_date" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Finance Company</label>
                <input type="text" name="finance_company" class="form-control" placeholder="Company Name">
            </div>
            <div class="form-group">
                <label class="form-label">Monthly Installment (Rs.)</label>
                <input type="number" name="finance_installment" class="form-control" value="0.00">
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="background: #10b981;">Save Bike Record</button>
            <a href="{{ route('bike-sale.index') }}" class="btn" style="background: #e2e8f0; color: var(--dark);">Cancel</a>
        </div>
    </form>
</div>
@endsection
