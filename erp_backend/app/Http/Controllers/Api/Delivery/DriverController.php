<?php

namespace App\Http\Controllers\Api\Delivery;

use App\Http\Controllers\Controller;
use App\Models\Delivery\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        $query = Driver::with('user');
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->is_available !== null) $query->where('is_available', $request->boolean('is_available'));
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(Driver::create($request->all()), 201);
    }

    public function show(Driver $driver)
    {
        return response()->json($driver->load(['user', 'shipments']));
    }

    public function update(Request $request, Driver $driver)
    {
        $driver->update($request->all());
        return response()->json($driver);
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();
        return response()->json(['message' => 'Deleted']);
    }

    public function toggleAvailability(Driver $driver)
    {
        $driver->update(['is_available' => !$driver->is_available]);
        return response()->json($driver);
    }

    public function updateLocation(Request $request, Driver $driver)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);
        $driver->update([
            'current_latitude' => $request->latitude,
            'current_longitude' => $request->longitude,
        ]);
        return response()->json($driver);
    }
}
