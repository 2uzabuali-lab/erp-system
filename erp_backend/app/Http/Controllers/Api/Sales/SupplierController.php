<?php

namespace App\Http\Controllers\Api\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->search) $query->where('name', 'like', "%{$request->search}%");
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(Supplier::create($request->all()), 201);
    }

    public function show(Supplier $supplier)
    {
        return response()->json($supplier->load('purchases'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($request->all());
        return response()->json($supplier);
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
