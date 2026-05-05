<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockRequestRequest;
use App\Http\Resources\StockRequestResource;
use App\Models\Item;
use App\Models\StockRequest;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StockRequestController extends Controller
{
    public function __construct(private StockService $stockService) {}

    public function index(Request $request): JsonResponse
    {
        $requests = StockRequest::with(['item.category'])
            ->byUser($request->user()->id)
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15);

        return StockRequestResource::collection($requests)->response();
    }

    public function store(StoreStockRequestRequest $request): JsonResponse
    {
        $item = Item::with('category')->findOrFail($request->item_id);

        if ($item->category->requires_approval) {
            $stockRequest = StockRequest::create([
                ...$request->validated(),
                'user_id'   => $request->user()->id,
                'status'    => 'pending',
                'is_synced' => true,
            ]);

            return response()->json([
                'message' => 'Permintaan dibuat, menunggu persetujuan admin.',
                'data'    => new StockRequestResource($stockRequest->load(['item', 'user.division'])),
            ], 201);
        }

        $transaction = $this->stockService->directCheckout(
            $item,
            $request->quantity_requested,
            $request->user()->id,
            $request->reason,
        );

        return response()->json([
            'message'        => 'Barang berhasil dicatat.',
            'transaction_id' => $transaction->id,
        ], 201);
    }

    public function show(Request $request, StockRequest $stockRequest): JsonResponse
    {
        abort_if($stockRequest->user_id !== $request->user()->id, 403);
        $stockRequest->load(['item.category', 'user.division', 'approvedBy']);
        return (new StockRequestResource($stockRequest))->response();
    }
}
