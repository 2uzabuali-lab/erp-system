<?php

namespace App\Http\Controllers\Api\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Inventory\Inventory;
use App\Models\Inventory\InventoryMovement;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::with(['product', 'warehouse']);
        if ($request->warehouse_id) $query->where('warehouse_id', $request->warehouse_id);
        if ($request->low_stock) $query->whereColumn('quantity', '<=', 'min_quantity');
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'quantity' => 'required|integer|min:0',
        ]);
        return response()->json(Inventory::create($request->all()), 201);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $inventory->update($request->all());
        return response()->json($inventory);
    }

    public function adjust(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|integer',
        ]);

        $inventory = Inventory::firstOrCreate(
            ['product_id' => $request->product_id, 'warehouse_id' => $request->warehouse_id],
            ['quantity' => 0]
        );

        if ($request->type === 'in') {
            $inventory->increment('quantity', $request->quantity);
        } elseif ($request->type === 'out') {
            $inventory->decrement('quantity', $request->quantity);
        } else {
            $inventory->update(['quantity' => $request->quantity]);
        }

        InventoryMovement::create([
            'product_id' => $request->product_id,
            'warehouse_id' => $request->warehouse_id,
            'type' => $request->type,
            'quantity' => $request->quantity,
            'notes' => $request->notes,
            'created_by' => $request->user()?->id,
        ]);

        return response()->json($inventory->fresh()->load(['product', 'warehouse']));
    }

    public function movements(Request $request)
    {
        $query = InventoryMovement::with(['product', 'warehouse', 'createdBy']);
        if ($request->product_id) $query->where('product_id', $request->product_id);
        if ($request->warehouse_id) $query->where('warehouse_id', $request->warehouse_id);
        return response()->json($query->orderByDesc('created_at')->paginate(20));
    }
}
