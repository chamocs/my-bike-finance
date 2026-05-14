@extends('layouts.app')

@section('title', 'Add Income')
@section('header', 'Add Income Record')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('income.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required id="category-select">
                    <option value="Bike Sale Income">Bike Sale Income</option>
                    <option value="Service Income">Service Income</option>
                    <option value="Finance Income">Finance Income</option>
                    <option value="Interest Income">Interest Income</option>
                    <option value="Investment Returns">Investment Returns</option>
                    <option value="Other Income">Other Income</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Title / Description</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Sold Pulsar 150 to Kamara" required>
        </div>

        <div class="form-group">
            <label class="form-label">Amount (Rs.)</label>
            <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
        </div>

        <div id="extra-fields" style="display: none; border-top: 1px solid #f1f5f9; padding-top: 1.5rem; margin-top: 1.5rem;">
            <h4 style="margin-bottom: 1rem;">Additional Bike Sale Details</h4>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label class="form-label">Bike Name</label>
                    <input type="text" name="bike_name" class="form-control" placeholder="Bike Name">
                </div>
                <div class="form-group">
                    <label class="form-label">Buyer Name</label>
                    <input type="text" name="buyer_name" class="form-control" placeholder="Buyer Name">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label class="form-label">Broker Payment</label>
                    <input type="number" step="0.01" name="broker_payment" class="form-control" placeholder="0.00">
                </div>
                <div class="form-group">
                    <label class="form-label">Profit</label>
                    <input type="number" step="0.01" name="profit" class="form-control" placeholder="0.00">
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">Save Record</button>
            <a href="{{ route('income.index') }}" class="btn" style="background: #e2e8f0; color: var(--dark);">Cancel</a>
        </div>
    </form>
</div>

@section('scripts')
<script>
    const categorySelect = document.getElementById('category-select');
    const extraFields = document.getElementById('extra-fields');

    categorySelect.addEventListener('change', function() {
        if (this.value === 'Bike Sale Income') {
            extraFields.style.display = 'block';
        } else {
            extraFields.style.display = 'none';
        }
    });
</script>
@endsection
@endsection
