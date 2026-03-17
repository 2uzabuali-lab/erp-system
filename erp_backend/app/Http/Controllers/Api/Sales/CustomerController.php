<?php

namespace App\Http\Controllers\Api\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();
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
        return response()->json(Customer::create($request->all()), 201);
    }

    public function show(Customer $customer)
    {
        return response()->json($customer->load('sales'));
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->update($request->all());
        return response()->json($customer);
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
