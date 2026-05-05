<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StockRequest;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = [
            'total_items'      => Item::active()->count(),
            'low_stock_items'  => Item::active()->lowStock()->count(),
            'pending_requests' => StockRequest::where('status', 'pending')->count(),
            'total_users'      => User::active()->count(),
        ];

        $lowStock = Item::active()->lowStock()
            ->with('category:id,name')
            ->orderBy('stock_current')
            ->limit(8)
            ->get();

        $latestRequests = StockRequest::with(['user:id,name', 'item:id,name,unit'])
            ->where('status', 'pending')
            ->latest()
            ->limit(6)
            ->get();

        $chartData = Transaction::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(CASE WHEN type='in' THEN quantity ELSE 0 END) as total_in, SUM(CASE WHEN type='out' THEN quantity ELSE 0 END) as total_out")
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
            ->orderBy('month')
            ->get();

        return view('admin.dashboard', compact('summary', 'lowStock', 'latestRequests', 'chartData'));
    }
}
