<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use Illuminate\Http\JsonResponse;

class ItemController extends Controller
{
    public function index(): JsonResponse
    {
        $items = Item::with('category')
            ->active()
            ->select(['id', 'name', 'code', 'unit', 'stock_current', 'stock_minimum', 'category_id', 'updated_at'])
            ->orderBy('name')
            ->get();

        return ItemResource::collection($items)->response();
    }

    public function show(Item $item): JsonResponse
    {
        $item->load('category');
        return (new ItemResource($item))->response();
    }
}
