<?php

namespace App\Http\Controllers\Api\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\Product;
use App\Models\Sales\ProductCategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->product_category_id) $query->where('product_category_id', $request->product_category_id);
        if ($request->search) $query->where('name', 'like', "%{$request->search}%");
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(Product::create($request->all()), 201);
    }

    public function show(Product $product)
    {
        return response()->json($product->load(['category', 'inventories.warehouse']));
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->all());
        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Deleted']);
    }

    // Product Categories
    public function categories(Request $request)
    {
        $query = ProductCategory::with('children');
        if ($request->business_id) $query->where('business_id', $request->business_id);
        return response()->json($query->whereNull('parent_id')->get());
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(ProductCategory::create($request->all()), 201);
    }

    public function updateCategory(Request $request, ProductCategory $productCategory)
    {
        $productCategory->update($request->all());
        return response()->json($productCategory);
    }

    public function destroyCategory(ProductCategory $productCategory)
    {
        $productCategory->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
