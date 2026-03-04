<?php

namespace App\Http\Controllers\Api\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index(Request $request)
    {
        $query = Table::query();
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->status) $query->where('status', $request->status);
        return response()->json($query->paginate(50));
    }

    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|string',
            'seats' => 'nullable|integer|min:1',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(Table::create($request->all()), 201);
    }

    public function show(Table $table)
    {
        return response()->json($table->load(['orders', 'reservations']));
    }

    public function update(Request $request, Table $table)
    {
        $table->update($request->all());
        return response()->json($table);
    }

    public function destroy(Table $table)
    {
        $table->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
