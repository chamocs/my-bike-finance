<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use App\Models\BikeSale;
use App\Models\Loan;
use App\Models\OnlineTransfer;
use App\Models\Salary;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'income');
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $data = [];
        
        switch ($type) {
            case 'income':
                $data = Income::whereBetween('date', [$startDate, $endDate])->get();
                break;
            case 'expense':
                $data = Expense::whereBetween('date', [$startDate, $endDate])->get();
                break;
            case 'bike_profit':
                $data = BikeSale::where('status', 'Sold')
                    ->whereBetween('updated_at', [$startDate, $endDate])
                    ->get();
                break;
            case 'loan':
                $data = Loan::whereBetween('borrow_date', [$startDate, $endDate])->get();
                break;
            case 'transfer':
                $data = OnlineTransfer::whereBetween('transfer_date', [$startDate, $endDate])->get();
                break;
            case 'salary':
                $data = Salary::with('employee')->whereBetween('created_at', [$startDate, $endDate])->get();
                break;
        }

        return view('reports.index', compact('data', 'type', 'startDate', 'endDate'));
    }
}
