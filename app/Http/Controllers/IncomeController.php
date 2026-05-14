<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index()
    {
        $incomes = Income::latest()->paginate(10);
        return view('income.index', compact('incomes'));
    }

    public function create()
    {
        return view('income.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'category' => 'required',
            'bike_name' => 'nullable',
            'buyer_name' => 'nullable',
            'broker_payment' => 'nullable|numeric',
            'profit' => 'nullable|numeric',
        ]);

        Income::create($data);

        return redirect()->route('income.index')->with('success', 'Income record added successfully.');
    }

    public function show(Income $income)
    {
        return view('income.show', compact('income'));
    }

    public function edit(Income $income)
    {
        return view('income.edit', compact('income'));
    }

    public function update(Request $request, Income $income)
    {
        $data = $request->validate([
            'title' => 'required',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'category' => 'required',
            'bike_name' => 'nullable',
            'buyer_name' => 'nullable',
            'broker_payment' => 'nullable|numeric',
            'profit' => 'nullable|numeric',
        ]);

        $income->update($data);

        return redirect()->route('income.index')->with('success', 'Income record updated successfully.');
    }

    public function destroy(Income $income)
    {
        $income->delete();
        return redirect()->route('income.index')->with('success', 'Income record deleted successfully.');
    }
}
