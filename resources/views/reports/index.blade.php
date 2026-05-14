@extends('layouts.app')

@section('title', 'Reports')
@section('header', 'System Reports')

@section('content')
<div class="card">
    <form action="{{ route('reports') }}" method="GET" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; align-items: end; margin-bottom: 2rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 2rem;">
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">Report Type</label>
            <select name="type" class="form-control">
                <option value="income" {{ $type == 'income' ? 'selected' : '' }}>Daily Income Report</option>
                <option value="expense" {{ $type == 'expense' ? 'selected' : '' }}>Monthly Expense Report</option>
                <option value="bike_profit" {{ $type == 'bike_profit' ? 'selected' : '' }}>Bike Profit Report</option>
                <option value="loan" {{ $type == 'loan' ? 'selected' : '' }}>Loan Report</option>
                <option value="transfer" {{ $type == 'transfer' ? 'selected' : '' }}>Transfer Report</option>
                <option value="salary" {{ $type == 'salary' ? 'selected' : '' }}>Salary Report</option>
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <button type="submit" class="btn btn-primary" style="height: 42px;">Generate Report</button>
    </form>

    <div class="table-container">
        @if($type == 'income')
            <table>
                <thead>
                    <tr><th>Date</th><th>Title</th><th>Category</th><th>Amount</th></tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr><td>{{ $item->date }}</td><td>{{ $item->title }}</td><td>{{ $item->category }}</td><td>Rs. {{ number_format($item->amount, 2) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @elseif($type == 'expense')
            <table>
                <thead>
                    <tr><th>Date</th><th>Title</th><th>Category</th><th>Sub-Category</th><th>Amount</th></tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr><td>{{ $item->date }}</td><td>{{ $item->title }}</td><td>{{ $item->category }}</td><td>{{ $item->sub_category }}</td><td>Rs. {{ number_format($item->amount, 2) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @elseif($type == 'bike_profit')
            <table>
                <thead>
                    <tr><th>Bike Name</th><th>Purchase Price</th><th>Sale Price</th><th>Expenses</th><th>Profit</th></tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        @php $totalExp = $item->parts_cost + $item->paint_cost + $item->service_charge + $item->broker_payment; @endphp
                        <tr>
                            <td>{{ $item->bike_name }}</td>
                            <td>Rs. {{ number_format($item->purchase_price, 2) }}</td>
                            <td>Rs. {{ number_format($item->sale_price, 2) }}</td>
                            <td>Rs. {{ number_format($totalExp, 2) }}</td>
                            <td style="font-weight: 700;">Rs. {{ number_format($item->sale_price - ($item->purchase_price + $totalExp), 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif($type == 'loan')
            <table>
                <thead>
                    <tr><th>Borrow Date</th><th>Person Name</th><th>Amount</th><th>Interest</th><th>Paid</th><th>Remaining</th></tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr>
                            <td>{{ $item->borrow_date }}</td>
                            <td>{{ $item->person_name }}</td>
                            <td>Rs. {{ number_format($item->amount, 2) }}</td>
                            <td>{{ $item->interest_rate }}%</td>
                            <td>Rs. {{ number_format($item->paid_amount, 2) }}</td>
                            <td>Rs. {{ number_format($item->remaining_balance, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif($type == 'transfer')
            <table>
                <thead>
                    <tr><th>Date</th><th>Customer</th><th>Service</th><th>Total</th><th>Cash</th><th>Bank</th><th>Pending</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr>
                            <td>{{ $item->transfer_date }}</td>
                            <td>{{ $item->customer_name }}</td>
                            <td>{{ $item->service_type }}</td>
                            <td>Rs. {{ number_format($item->total_amount, 2) }}</td>
                            <td>Rs. {{ number_format($item->cash_paid, 2) }}</td>
                            <td>Rs. {{ number_format($item->transfer_amount, 2) }}</td>
                            <td>Rs. {{ number_format($item->pending_balance, 2) }}</td>
                            <td>{{ $item->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif($type == 'salary')
            <table>
                <thead>
                    <tr><th>Month/Year</th><th>Employee</th><th>Working Days</th><th>Total Salary</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr>
                            <td>{{ $item->month }}/{{ $item->year }}</td>
                            <td>{{ $item->employee->name }}</td>
                            <td>{{ $item->working_days }}</td>
                            <td>Rs. {{ number_format($item->total_salary, 2) }}</td>
                            <td>{{ $item->paid_status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    
    <div style="margin-top: 2rem; text-align: right;">
        <button onclick="window.print()" class="btn" style="background: var(--dark); color: white;">
            <i class="fas fa-print"></i> Print Report
        </button>
    </div>
</div>
@endsection
