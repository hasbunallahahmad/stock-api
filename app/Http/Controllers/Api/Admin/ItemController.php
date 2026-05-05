<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function __construct(private StockService $stockService) {}

    public function index(): JsonResponse
    {
        $items = Item::with('category')
            ->orderBy('name')
            ->paginate(20);

        return ItemResource::collection($items)->response();
    }

    public function store(StoreItemRequest $request): JsonResponse
    {
        $item = Item::create($request->validated());
        return response()->json([
            'message' => 'Barang berhasil ditambahkan.',
            'data'    => new ItemResource($item->load('category')),
        ], 201);
    }

    public function show(Item $item): JsonResponse
    {
        return (new ItemResource($item->load('category')))->response();
    }

    public function update(UpdateItemRequest $request, Item $item): JsonResponse
    {
        $item->update($request->validated());
        return response()->json([
            'message' => 'Barang berhasil diupdate.',
            'data'    => new ItemResource($item->load('category')),
        ]);
    }

    public function destroy(Item $item): JsonResponse
    {
        $item->delete();
        return response()->json(['message' => 'Barang berhasil dihapus.']);
    }

    public function addStock(Request $request, Item $item): JsonResponse
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'notes'    => ['nullable', 'string'],
        ]);

        $this->stockService->addStock($item, $request->quantity, $request->user()->id, $request->notes);

        return response()->json([
            'message'       => 'Stok berhasil ditambahkan.',
            'stock_current' => $item->fresh()->stock_current,
        ]);
    }
}
