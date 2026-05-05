<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StockRequest;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'summary' => [
                'total_items'      => Item::active()->count(),
                'low_stock_items'  => Item::active()->lowStock()->count(),
                'pending_requests' => StockRequest::where('status', 'pending')->count(),
                'total_users'      => User::active()->count(),
            ],
            'low_stock' => Item::active()->lowStock()
                ->with('category:id,name')
                ->select(['id', 'name', 'unit', 'stock_current', 'stock_minimum', 'category_id'])
                ->orderBy('stock_current')
                ->limit(10)
                ->get(),
            'latest_requests' => StockRequest::with(['user:id,name', 'item:id,name,unit'])
                ->where('status', 'pending')
                ->latest()
                ->limit(5)
                ->get(),
            'monthly_chart' => Transaction::selectRaw(
                "DATE_FORMAT(created_at, '%Y-%m') as month,
                     SUM(CASE WHEN type='in'  THEN quantity ELSE 0 END) as total_in,
                     SUM(CASE WHEN type='out' THEN quantity ELSE 0 END) as total_out"
            )
                ->where('created_at', '>=', now()->subMonths(6))
                ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
                ->orderBy('month')
                ->get(),
        ]);
    }
}
