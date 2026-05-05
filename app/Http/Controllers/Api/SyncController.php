<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StockRequest;
use App\Models\SyncLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function pull(Request $request): JsonResponse
    {
        $lastSync = $request->filled('last_sync_at')
            ? now()->parse($request->last_sync_at)
            : now()->subYears(10);

        $items = Item::with('category')
            ->active()
            ->where('updated_at', '>', $lastSync)
            ->select(['id', 'name', 'code', 'unit', 'stock_current', 'stock_minimum', 'category_id', 'updated_at'])
            ->get();

        $myRequests = StockRequest::with('item:id,name,unit')
            ->byUser($request->user()->id)
            ->where('updated_at', '>', $lastSync)
            ->get();

        SyncLog::updateOrCreate(
            [
                'user_id'   => $request->user()->id,
                'device_id' => $request->input('device_id', 'unknown'),
            ],
            [
                'last_sync_at'   => now(),
                'records_pulled' => $items->count() + $myRequests->count(),
                'status'         => 'success',
            ]
        );

        return response()->json([
            'sync_at'  => now()->toISOString(),
            'items'    => $items,
            'requests' => $myRequests,
        ]);
    }
}
