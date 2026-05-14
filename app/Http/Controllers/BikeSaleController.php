<?php

namespace App\Http\Controllers;

use App\Models\BikeSale;
use App\Models\Income;
use Illuminate\Http\Request;

class BikeSaleController extends Controller
{
    public function index()
    {
        $sales = BikeSale::latest()->paginate(10);
        return view('bike-sale.index', compact('sales'));
    }

    public function create()
    {
        return view('bike-sale.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bike_name' => 'required',
            'purchase_price' => 'required|numeric',
            'model' => 'nullable',
            'number_plate' => 'nullable',
            'sale_price' => 'nullable|numeric',
            'parts_cost' => 'nullable|numeric',
            'paint_cost' => 'nullable|numeric',
            'service_charge' => 'nullable|numeric',
            'broker_payment' => 'nullable|numeric',
            'finance_date' => 'nullable|date',
            'finance_company' => 'nullable',
            'finance_installment' => 'nullable|numeric',
        ]);

        $bikeSale = BikeSale::create($data);

        // If sold, record as income
        if ($request->status == 'Sold' && $request->sale_price > 0) {
            $totalCost = $bikeSale->purchase_price + $bikeSale->parts_cost + $bikeSale->paint_cost + $bikeSale->service_charge + $bikeSale->broker_payment;
            $profit = $bikeSale->sale_price - $totalCost;
            
            Income::create([
                'title' => 'Sale of ' . $bikeSale->bike_name,
                'amount' => $bikeSale->sale_price,
                'date' => date('Y-m-d'),
                'category' => 'Bike Sale Income',
                'reference_id' => $bikeSale->id
            ]);
            
            $bikeSale->update(['status' => 'Sold']);
        }

        return redirect()->route('bike-sale.index')->with('success', 'Bike record added successfully.');
    }

    public function edit(BikeSale $bikeSale)
    {
        return view('bike-sale.edit', compact('bikeSale'));
    }

    public function update(Request $request, BikeSale $bikeSale)
    {
        $data = $request->validate([
            'bike_name' => 'required',
            'purchase_price' => 'required|numeric',
            'status' => 'required',
            'sale_price' => 'nullable|numeric',
            // ... add others
        ]);

        $bikeSale->update($request->all());

        return redirect()->route('bike-sale.index')->with('success', 'Bike record updated successfully.');
    }

    public function destroy(BikeSale $bikeSale)
    {
        $bikeSale->delete();
        return redirect()->route('bike-sale.index')->with('success', 'Bike record deleted successfully.');
    }
}
