<?php

namespace App\Http\Controllers\Api\CRM;

use App\Http\Controllers\Controller;
use App\Models\CRM\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with(['contact', 'createdBy']);
        if ($request->contact_id) $query->where('contact_id', $request->contact_id);
        if ($request->type) $query->where('type', $request->type);
        return response()->json($query->orderByDesc('date')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'type' => 'required|in:call,email,meeting,note,task',
            'title' => 'required|string',
            'date' => 'required|date',
        ]);
        $data = $request->all();
        $data['created_by'] = $request->user()?->id;
        return response()->json(Activity::create($data), 201);
    }

    public function show(Activity $activity)
    {
        return response()->json($activity->load(['contact', 'createdBy']));
    }

    public function update(Request $request, Activity $activity)
    {
        $activity->update($request->all());
        return response()->json($activity);
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
