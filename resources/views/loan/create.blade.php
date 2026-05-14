@extends('layouts.app')

@section('title', 'Add New Loan')
@section('header', 'New Loan Record')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('loan.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Person Name</label>
                <input type="text" name="person_name" class="form-control" placeholder="Name of the person" required>
            </div>
            <div class="form-group">
                <label class="form-label">Borrow Date</label>
                <input type="date" name="borrow_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Loan Amount (Rs.)</label>
                <input type="number" id="loan_amount" name="amount" class="form-control" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label class="form-label">Interest Rate (%)</label>
                <input type="number" step="0.01" name="interest_rate" class="form-control" value="0.00">
            </div>
            <div class="form-group">
                <label class="form-label">Return Date (Expected)</label>
                <input type="date" name="return_date" class="form-control">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Paid Amount (Rs.)</label>
                <input type="number" id="paid_amount" name="paid_amount" class="form-control" value="0.00">
            </div>
            <div class="form-group">
                <label class="form-label">Remaining Balance (Rs.)</label>
                <input type="number" id="remaining_balance" name="remaining_balance" class="form-control" value="0.00" readonly style="background: #f1f5f9;">
            </div>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="background: #f59e0b;">Save Loan Record</button>
            <a href="{{ route('loan.index') }}" class="btn" style="background: #e2e8f0; color: var(--dark);">Cancel</a>
        </div>
    </form>
</div>

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loanAmountInput = document.getElementById('loan_amount');
        const paidAmountInput = document.getElementById('paid_amount');
        const remainingBalanceInput = document.getElementById('remaining_balance');

        function calculateRemaining() {
            const amount = parseFloat(loanAmountInput.value) || 0;
            const paid = parseFloat(paidAmountInput.value) || 0;
            remainingBalanceInput.value = (amount - paid).toFixed(2);
        }

        if (loanAmountInput) {
            loanAmountInput.addEventListener('input', calculateRemaining);
            loanAmountInput.addEventListener('change', calculateRemaining);
        }
        if (paidAmountInput) {
            paidAmountInput.addEventListener('input', calculateRemaining);
            paidAmountInput.addEventListener('change', calculateRemaining);
        }
    });
</script>
@endsection
@endsection
