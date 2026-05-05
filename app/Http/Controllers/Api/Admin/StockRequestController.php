<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveStockRequestRequest;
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
        $requests = StockRequest::with(['item.category', 'user.division'])
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20);

        return StockRequestResource::collection($requests)->response();
    }

    public function approve(ApproveStockRequestRequest $request, StockRequest $stockRequest): JsonResponse
    {
        abort_if($stockRequest->status !== 'pending', 422, 'Request sudah diproses.');

        $this->stockService->approveRequest($stockRequest, $request->user()->id);

        return response()->json(['message' => 'Permintaan disetujui.']);
    }

    public function reject(ApproveStockRequestRequest $request, StockRequest $stockRequest): JsonResponse
    {
        abort_if($stockRequest->status !== 'pending', 422, 'Request sudah diproses.');

        $stockRequest->update([
            'status' => 'rejected',
            'notes'  => $request->notes,
        ]);

        return response()->json(['message' => 'Permintaan ditolak.']);
    }
}
