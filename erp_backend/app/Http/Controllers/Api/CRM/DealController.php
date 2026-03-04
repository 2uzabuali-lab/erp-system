<?php

namespace App\Http\Controllers\Api\CRM;

use App\Http\Controllers\Controller;
use App\Models\CRM\Deal;
use Illuminate\Http\Request;

class DealController extends Controller
{
    public function index(Request $request)
    {
        $query = Deal::with(['contact', 'assignedTo']);
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->stage) $query->where('stage', $request->stage);
        if ($request->assigned_to) $query->where('assigned_to', $request->assigned_to);
        return response()->json($query->orderByDesc('created_at')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'title' => 'required|string',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(Deal::create($request->all()), 201);
    }

    public function show(Deal $deal)
    {
        return response()->json($deal->load(['contact', 'assignedTo']));
    }

    public function update(Request $request, Deal $deal)
    {
        $deal->update($request->all());
        return response()->json($deal);
    }

    public function destroy(Deal $deal)
    {
        $deal->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
