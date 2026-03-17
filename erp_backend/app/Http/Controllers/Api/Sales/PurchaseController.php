<?php

namespace App\Http\Controllers\Api\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\Purchase;
use App\Models\Sales\PurchaseItem;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'createdBy']);
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->status) $query->where('status', $request->status);
        return response()->json($query->orderByDesc('created_at')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.cost' => 'required|numeric|min:0',
        ]);

        $subtotal = collect($request->items)->sum(fn($i) => $i['cost'] * $i['quantity']);
        $tax = $subtotal * 0.15;
        $discount = $request->discount ?? 0;

        $purchase = Purchase::create([
            'reference_number' => 'PO-' . date('Ymd') . '-' . str_pad(Purchase::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT),
            'supplier_id' => $request->supplier_id,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $subtotal + $tax - $discount,
            'status' => $request->status ?? 'draft',
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_status ?? 'pending',
            'notes' => $request->notes,
            'due_date' => $request->due_date,
            'business_id' => $request->business_id,
            'created_by' => $request->user()?->id,
        ]);

        foreach ($request->items as $item) {
            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'cost' => $item['cost'],
                'total' => $item['cost'] * $item['quantity'],
            ]);
        }

        return response()->json($purchase->load(['items.product', 'supplier']), 201);
    }

    public function show(Purchase $purchase)
    {
        return response()->json($purchase->load(['supplier', 'items.product', 'createdBy']));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $purchase->update($request->all());
        return response()->json($purchase);
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
