<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\Sales\Sale;
use App\Models\Sales\Purchase;
use App\Models\Sales\Customer;
use App\Models\Sales\Product;
use App\Models\HR\Employee;
use App\Models\Inventory\Inventory;
use App\Models\CRM\Contact;
use App\Models\CRM\Deal;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $businessId = $request->business_id;

        $totalSales = Sale::when($businessId, fn($q) => $q->where('business_id', $businessId))
            ->where('status', 'completed')->sum('total');

        $totalPurchases = Purchase::when($businessId, fn($q) => $q->where('business_id', $businessId))
            ->where('status', 'received')->sum('total');

        $totalCustomers = Customer::when($businessId, fn($q) => $q->where('business_id', $businessId))->count();
        $totalProducts = Product::when($businessId, fn($q) => $q->where('business_id', $businessId))->count();
        $totalEmployees = Employee::when($businessId, fn($q) => $q->where('business_id', $businessId))
            ->where('status', 'active')->count();

        $lowStockCount = Inventory::whereColumn('quantity', '<=', 'min_quantity')
            ->where('min_quantity', '>', 0)->count();

        $pendingDeals = Deal::when($businessId, fn($q) => $q->where('business_id', $businessId))
            ->whereNotIn('stage', ['closed_won', 'closed_lost'])->count();

        $dealsValue = Deal::when($businessId, fn($q) => $q->where('business_id', $businessId))
            ->whereNotIn('stage', ['closed_won', 'closed_lost'])->sum('value');

        $recentSales = Sale::with('customer')
            ->when($businessId, fn($q) => $q->where('business_id', $businessId))
            ->orderByDesc('created_at')->limit(5)->get();

        $monthlySales = Sale::when($businessId, fn($q) => $q->where('business_id', $businessId))
            ->where('status', 'completed')
            ->whereYear('created_at', date('Y'))
            ->selectRaw('CAST(strftime("%m", created_at) AS INTEGER) as month, SUM(total) as total')
            ->groupBy('month')->orderBy('month')->get();

        return response()->json([
            'total_sales' => $totalSales,
            'total_purchases' => $totalPurchases,
            'total_customers' => $totalCustomers,
            'total_products' => $totalProducts,
            'total_employees' => $totalEmployees,
            'low_stock_count' => $lowStockCount,
            'pending_deals' => $pendingDeals,
            'deals_value' => $dealsValue,
            'recent_sales' => $recentSales,
            'monthly_sales' => $monthlySales,
            'businesses_count' => Business::count(),
        ]);
    }
}
