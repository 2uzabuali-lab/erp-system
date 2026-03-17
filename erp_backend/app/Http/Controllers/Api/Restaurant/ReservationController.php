<?php

namespace App\Http\Controllers\Api\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with('table');
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->date) $query->whereDate('date', $request->date);
        if ($request->status) $query->where('status', $request->status);
        return response()->json($query->orderBy('date')->orderBy('time')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_id' => 'required|exists:restaurant_tables,id',
            'customer_name' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'guests' => 'required|integer|min:1',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(Reservation::create($request->all()), 201);
    }

    public function show(Reservation $reservation)
    {
        return response()->json($reservation->load('table'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $reservation->update($request->all());
        return response()->json($reservation);
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
