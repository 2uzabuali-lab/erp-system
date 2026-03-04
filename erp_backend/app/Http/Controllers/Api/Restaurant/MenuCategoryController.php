<?php

namespace App\Http\Controllers\Api\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\MenuCategory;
use Illuminate\Http\Request;

class MenuCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = MenuCategory::with('menuItems');
        if ($request->business_id) $query->where('business_id', $request->business_id);
        return response()->json($query->orderBy('sort_order')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(MenuCategory::create($request->all()), 201);
    }

    public function show(MenuCategory $menuCategory)
    {
        return response()->json($menuCategory->load('menuItems'));
    }

    public function update(Request $request, MenuCategory $menuCategory)
    {
        $menuCategory->update($request->all());
        return response()->json($menuCategory);
    }

    public function destroy(MenuCategory $menuCategory)
    {
        $menuCategory->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
