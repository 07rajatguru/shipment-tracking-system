<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::query();

        if ($request->search) {
            $query->where('tracking_number', 'like', '%' . $request->search . '%');
        }

        $shipments = $query->latest()->paginate(10)->withQueryString();

        return view('shipments.index', compact('shipments'));
    }

    public function show($id)
    {
        $shipment = Shipment::with([
            'statusLogs' => function ($query) {
                $query->orderBy('created_at', 'asc');
            }
        ])->findOrFail($id);

        return view('shipments.show', compact('shipment'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tracking_number' => 'required|unique:shipments,tracking_number',
            'sender_name' => 'required',
            'sender_address' => 'required',
            'receiver_name' => 'required',
            'receiver_address' => 'required',
            'status' => 'required|in:Pending,In Transit,Delivered',
        ]);

        $shipment = Shipment::create($request->all());

        $shipment->statusLogs()->create([
            'status' => $shipment->status,
            'location' => 'Origin'
        ]);

        return redirect()->route('shipments.index');
    }
}
