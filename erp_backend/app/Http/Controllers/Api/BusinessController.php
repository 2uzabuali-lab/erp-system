<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function index()
    {
        return response()->json(Business::paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:university,restaurant,delivery,general',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'currency' => 'nullable|string|max:10',
        ]);

        $business = Business::create($request->all());
        return response()->json($business, 201);
    }

    public function show(Business $business)
    {
        return response()->json($business);
    }

    public function update(Request $request, Business $business)
    {
        $business->update($request->all());
        return response()->json($business);
    }

    public function destroy(Business $business)
    {
        $business->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    public function dashboard(Business $business)
    {
        $stats = [
            'users_count' => $business->users()->count(),
            'type' => $business->type,
        ];

        return response()->json($stats);
    }
}
