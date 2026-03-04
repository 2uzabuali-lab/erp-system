<?php

namespace App\Http\Controllers\Api\CRM;

use App\Http\Controllers\Controller;
use App\Models\CRM\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::withCount(['deals', 'activities']);
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->status) $query->where('status', $request->status);
        if ($request->search) $query->where('name', 'like', "%{$request->search}%");
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(Contact::create($request->all()), 201);
    }

    public function show(Contact $contact)
    {
        return response()->json($contact->load(['deals', 'activities']));
    }

    public function update(Request $request, Contact $contact)
    {
        $contact->update($request->all());
        return response()->json($contact);
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
