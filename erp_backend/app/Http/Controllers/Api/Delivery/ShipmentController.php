<?php

namespace App\Http\Controllers\Api\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Delivery\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::with(['driver.user', 'zone']);
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->status) $query->where('status', $request->status);
        if ($request->driver_id) $query->where('driver_id', $request->driver_id);
        return response()->json($query->orderByDesc('created_at')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'pickup_address' => 'required|string',
            'delivery_address' => 'required|string',
            'business_id' => 'required|exists:businesses,id',
        ]);

        $data = $request->all();
        $data['tracking_number'] = 'SHP-' . strtoupper(Str::random(8));

        return response()->json(Shipment::create($data), 201);
    }

    public function show(Shipment $shipment)
    {
        return response()->json($shipment->load(['driver.user', 'zone']));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $shipment->update($request->all());
        return response()->json($shipment);
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        $request->validate(['status' => 'required|in:pending,assigned,picked_up,in_transit,delivered,cancelled']);
        $data = ['status' => $request->status];
        if ($request->status === 'delivered') {
            $data['actual_delivery'] = now();
        }
        $shipment->update($data);
        return response()->json($shipment);
    }

    public function assignDriver(Request $request, Shipment $shipment)
    {
        $request->validate(['driver_id' => 'required|exists:drivers,id']);
        $shipment->update(['driver_id' => $request->driver_id, 'status' => 'assigned']);
        return response()->json($shipment->load('driver.user'));
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function track(string $trackingNumber)
    {
        $shipment = Shipment::where('tracking_number', $trackingNumber)->with(['driver.user'])->firstOrFail();
        return response()->json($shipment);
    }
}
