<?php

namespace App\Http\Controllers\Api\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\Sale;
use App\Models\Sales\SaleItem;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'createdBy']);
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->status) $query->where('status', $request->status);
        if ($request->payment_status) $query->where('payment_status', $request->payment_status);
        return response()->json($query->orderByDesc('created_at')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $subtotal = collect($request->items)->sum(fn($i) => $i['price'] * $i['quantity']);
        $tax = $subtotal * 0.15;
        $discount = $request->discount ?? 0;

        $sale = Sale::create([
            'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad(Sale::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT),
            'customer_id' => $request->customer_id,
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
            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'discount' => $item['discount'] ?? 0,
                'total' => ($item['price'] * $item['quantity']) - ($item['discount'] ?? 0),
            ]);
        }

        return response()->json($sale->load(['items.product', 'customer']), 201);
    }

    public function show(Sale $sale)
    {
        return response()->json($sale->load(['customer', 'items.product', 'createdBy']));
    }

    public function update(Request $request, Sale $sale)
    {
        $sale->update($request->all());
        return response()->json($sale);
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
