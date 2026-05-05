<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    public function __construct(private StockService $stockService) {}

    public function index(Request $request)
    {
        $items = Item::with('category')
            ->when($request->search, fn($q, $s) => $q->where('name', 'like', "%$s%")->orWhere('code', 'like', "%$s%"))
            ->when($request->category, fn($q, $c) => $q->where('category_id', $c))
            ->when($request->stock === 'low', fn($q) => $q->lowStock())
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::active()->orderBy('name')->get();

        return view('admin.items.index', compact('items', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('admin.items.create', compact('categories'));
    }

    public function store(StoreItemRequest $request)
    {
        Item::create($request->validated());
        return redirect()->route('admin.items.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Item $item)
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(UpdateItemRequest $request, Item $item)
    {
        $item->update($request->validated());
        return redirect()->route('admin.items.index')->with('success', 'Barang berhasil diupdate.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('admin.items.index')->with('success', 'Barang berhasil dihapus.');
    }

    public function addStock(Request $request, Item $item)
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:1'], 'notes' => ['nullable', 'string']]);
        $this->stockService->addStock($item, $request->quantity, Auth::id(), $request->notes);
        return redirect()->route('admin.items.index')->with('success', "Stok {$item->name} berhasil ditambahkan.");
    }
}
