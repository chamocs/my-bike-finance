<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::latest()->paginate(10);
        return view('loan.index', compact('loans'));
    }

    public function create()
    {
        return view('loan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'person_name' => 'required',
            'amount' => 'required|numeric',
            'borrow_date' => 'required|date',
        ]);

        $data = $request->all();
        $data['remaining_balance'] = $request->amount - $request->paid_amount;

        Loan::create($data);

        return redirect()->route('loan.index')->with('success', 'Loan record added successfully.');
    }

    public function edit(Loan $loan)
    {
        return view('loan.edit', compact('loan'));
    }

    public function update(Request $request, Loan $loan)
    {
        $data = $request->all();
        $data['remaining_balance'] = $request->amount - $request->paid_amount;
        
        $loan->update($data);

        return redirect()->route('loan.index')->with('success', 'Loan record updated successfully.');
    }

    public function destroy(Loan $loan)
    {
        $loan->delete();
        return redirect()->route('loan.index')->with('success', 'Loan record deleted successfully.');
    }

    public function payFull(Loan $loan)
    {
        $loan->update([
            'paid_amount' => $loan->amount,
            'remaining_balance' => 0,
            'status' => 'Paid'
        ]);

        return redirect()->route('loan.index')->with('success', 'Loan marked as fully paid.');
    }
}
