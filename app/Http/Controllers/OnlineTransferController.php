<?php

namespace App\Http\Controllers;

use App\Models\OnlineTransfer;
use Illuminate\Http\Request;

class OnlineTransferController extends Controller
{
    public function index()
    {
        $transfers = OnlineTransfer::latest()->paginate(10);
        return view('online-transfer.index', compact('transfers'));
    }

    public function create()
    {
        return view('online-transfer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'service_type' => 'required',
            'total_amount' => 'required|numeric',
            'transfer_date' => 'required|date',
        ]);

        $data = $request->all();
        
        // Logic: Only subtract transfer_amount if status is 'Completed'
        $pending = $request->total_amount - $request->cash_paid;
        if ($request->status == 'Completed') {
            $pending -= $request->transfer_amount;
        }
        $data['pending_balance'] = $pending;

        OnlineTransfer::create($data);

        return redirect()->route('online-transfer.index')->with('success', 'Transfer record added successfully.');
    }

    public function edit(OnlineTransfer $onlineTransfer)
    {
        return view('online-transfer.edit', compact('onlineTransfer'));
    }

    public function update(Request $request, OnlineTransfer $onlineTransfer)
    {
        $data = $request->all();
        
        // Logic: Only subtract transfer_amount if status is 'Completed'
        $pending = $request->total_amount - $request->cash_paid;
        if ($request->status == 'Completed') {
            $pending -= $request->transfer_amount;
        }
        $data['pending_balance'] = $pending;
        
        $onlineTransfer->update($data);

        return redirect()->route('online-transfer.index')->with('success', 'Transfer record updated successfully.');
    }

    public function destroy(OnlineTransfer $onlineTransfer)
    {
        $onlineTransfer->delete();
        return redirect()->route('online-transfer.index')->with('success', 'Transfer record deleted successfully.');
    }

    public function complete(OnlineTransfer $onlineTransfer)
    {
        $onlineTransfer->update([
            'status' => 'Completed',
            'pending_balance' => $onlineTransfer->total_amount - ($onlineTransfer->cash_paid + $onlineTransfer->transfer_amount)
        ]);

        return redirect()->route('online-transfer.index')->with('success', 'Transfer marked as completed.');
    }
}
