<?php

namespace App\Http\Controllers\Api\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant\Order;
use App\Models\Restaurant\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['table', 'items.menuItem', 'createdBy']);
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->status) $query->where('status', $request->status);
        return response()->json($query->orderByDesc('created_at')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_id' => 'required|exists:businesses,id',
            'order_type' => 'nullable|in:dine_in,takeaway,delivery',
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $subtotal = collect($request->items)->sum(fn($i) => $i['price'] * $i['quantity']);
        $tax = $subtotal * 0.15;
        $discount = $request->discount ?? 0;
        $total = $subtotal + $tax - $discount;

        $order = Order::create([
            'table_id' => $request->table_id,
            'customer_name' => $request->customer_name,
            'order_type' => $request->order_type ?? 'dine_in',
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
            'notes' => $request->notes,
            'business_id' => $request->business_id,
            'created_by' => $request->user()?->id,
        ]);

        foreach ($request->items as $item) {
            OrderItem::create([
                'restaurant_order_id' => $order->id,
                'menu_item_id' => $item['menu_item_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'notes' => $item['notes'] ?? null,
            ]);
        }

        return response()->json($order->load(['items.menuItem', 'table']), 201);
    }

    public function show(Order $order)
    {
        return response()->json($order->load(['table', 'items.menuItem', 'createdBy']));
    }

    public function update(Request $request, Order $order)
    {
        $order->update($request->all());
        return response()->json($order);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate(['status' => 'required|in:pending,preparing,ready,served,completed,cancelled']);
        $order->update(['status' => $request->status]);
        return response()->json($order);
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
