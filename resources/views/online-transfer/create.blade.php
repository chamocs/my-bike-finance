@extends('layouts.app')

@section('title', 'Add New Transfer')
@section('header', 'New Transfer Record')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('online-transfer.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Customer Name</label>
                <input type="text" name="customer_name" class="form-control" placeholder="Customer Name" required>
            </div>
            <div class="form-group">
                <label class="form-label">Transfer Date</label>
                <input type="date" name="transfer_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Service Type</label>
            <input type="text" name="service_type" class="form-control" placeholder="e.g. Engine Repair, Bike Sale" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Total Amount (Rs.)</label>
                <input type="number" id="total_amount" name="total_amount" class="form-control" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label class="form-label">Cash Paid (Rs.)</label>
                <input type="number" id="cash_paid" name="cash_paid" class="form-control" value="0.00">
            </div>
            <div class="form-group">
                <label class="form-label">Bank Transfer (Rs.)</label>
                <input type="number" id="transfer_amount" name="transfer_amount" class="form-control" value="0.00">
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Pending Balance (Rs.)</label>
            <input type="number" id="pending_balance" name="pending_balance" class="form-control" value="0.00" readonly style="background: #f1f5f9;">
        </div>

        <div class="form-group">
            <label class="form-label">Payment Status</label>
            <select name="status" class="form-control" id="status-select">
                <option value="Pending">Pending</option>
                <option value="Completed">Completed</option>
            </select>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="background: #0ea5e9;">Save Transfer</button>
            <a href="{{ route('online-transfer.index') }}" class="btn" style="background: #e2e8f0; color: var(--dark);">Cancel</a>
        </div>
    </form>
</div>

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const totalInput = document.getElementById('total_amount');
        const cashInput = document.getElementById('cash_paid');
        const transferInput = document.getElementById('transfer_amount');
        const pendingInput = document.getElementById('pending_balance');
        const statusSelect = document.getElementById('status-select');

        function calculatePending() {
            const total = parseFloat(totalInput.value) || 0;
            const cash = parseFloat(cashInput.value) || 0;
            const transfer = parseFloat(transferInput.value) || 0;
            const status = statusSelect.value;
            
            let pending = total - cash;
            
            // Only subtract the bank transfer from the pending balance if it's "Completed" (verified)
            if (status === 'Completed') {
                pending -= transfer;
            }
            
            pendingInput.value = pending.toFixed(2);
            
            // Auto-update status if everything is paid in cash
            if (total > 0 && total - cash <= 0) {
                statusSelect.value = 'Completed';
            }
        }

        [totalInput, cashInput, transferInput].forEach(input => {
            if (input) {
                input.addEventListener('input', calculatePending);
                input.addEventListener('change', calculatePending);
            }
        });

        statusSelect.addEventListener('change', calculatePending);
    });
</script>
@endsection
@endsection
