<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Loan;
use App\Models\BikeSale;
use App\Models\OnlineTransfer;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        // Calculations
        $totalIncome = Income::sum('amount');
        $totalExpenses = Expense::sum('amount');
        $monthlyIncome = Income::where('date', '>=', $thisMonth)->sum('amount');
        $monthlyExpense = Expense::where('date', '>=', $thisMonth)->sum('amount');
        $monthlyProfit = $monthlyIncome - $monthlyExpense;

        $pendingLoans = Loan::where('status', 'Active')->sum('remaining_balance');
        $pendingFinance = BikeSale::where('status', 'Available')->sum('finance_installment'); // Assuming installments are pending for available bikes or just sum of all
        
        $todayExpenses = Expense::whereDate('date', $today)->sum('amount');
        
        $bikeSalesCount = BikeSale::where('status', 'Sold')->count();
        
        $rentDue = Expense::where('category', 'Business Expenses')
            ->where('sub_category', 'Rent')
            ->whereMonth('date', Carbon::now()->month)
            ->sum('amount'); // This might need logic to check if paid or not, for now just showing paid in current month

        $electricityBills = Expense::where('category', 'Utility Bills')
            ->where('sub_category', 'Electricity Bill')
            ->whereMonth('date', Carbon::now()->month)
            ->sum('amount');

        $waterBills = Expense::where('category', 'Utility Bills')
            ->where('sub_category', 'Water Bill')
            ->whereMonth('date', Carbon::now()->month)
            ->sum('amount');

        return view('dashboard', compact(
            'totalIncome',
            'totalExpenses',
            'monthlyProfit',
            'pendingLoans',
            'pendingFinance',
            'todayExpenses',
            'bikeSalesCount',
            'rentDue',
            'electricityBills',
            'waterBills'
        ));
    }
}
