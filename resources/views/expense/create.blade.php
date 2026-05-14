@extends('layouts.app')

@section('title', 'Add Expense')
@section('header', 'Add Expense Record')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('expense.store') }}" method="POST">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Date</label>
                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required id="category-select">
                    <option value="Business Expenses">Business Expenses</option>
                    <option value="Home Expenses">Home Expenses</option>
                    <option value="Bank & Savings">Bank & Savings</option>
                    <option value="Utility Bills">Utility Bills</option>
                    <option value="Vehicle Finance">Vehicle Finance</option>
                    <option value="Interest Payments">Interest Payments</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Sub-Category</label>
            <select name="sub_category" class="form-control" id="sub-category-select">
                <!-- Will be populated by JS -->
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Title / Description</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Paid Electricity Bill" required>
        </div>

        <div class="form-group">
            <label class="form-label">Amount (Rs.)</label>
            <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="background: var(--danger);">Save Expense</button>
            <a href="{{ route('expense.index') }}" class="btn" style="background: #e2e8f0; color: var(--dark);">Cancel</a>
        </div>
    </form>
</div>

@section('scripts')
<script>
    const subCategories = {
        'Business Expenses': ['Shop expenses', 'Parts', 'Paint', 'Service charges', 'Staff salary', 'Rent'],
        'Home Expenses': ['Food', 'Utility bills', 'Personal expenses'],
        'Bank & Savings': ['Savings deposits', 'Loan payments'],
        'Utility Bills': ['Electricity Bill', 'Water Bill'],
        'Vehicle Finance': ['Car Finance', 'Bike Finance'],
        'Interest Payments': ['Interest amount']
    };

    const categorySelect = document.getElementById('category-select');
    const subCategorySelect = document.getElementById('sub-category-select');

    function updateSubCategories() {
        const selected = categorySelect.value;
        const options = subCategories[selected] || [];
        subCategorySelect.innerHTML = '';
        options.forEach(opt => {
            const el = document.createElement('option');
            el.value = opt;
            el.textContent = opt;
            subCategorySelect.appendChild(el);
        });
    }

    categorySelect.addEventListener('change', updateSubCategories);
    updateSubCategories();
</script>
@endsection
@endsection
