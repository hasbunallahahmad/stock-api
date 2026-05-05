<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockRequest;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class StockService
{
    // Langsung ambil tanpa approval
    public function directCheckout(Item $item, int $qty, int $userId, ?string $reason): Transaction
    {
        return DB::transaction(function () use ($item, $qty, $userId, $reason) {
            $item = Item::lockForUpdate()->findOrFail($item->id);

            throw_if(
                $item->stock_current < $qty,
                new \Exception("Stok tidak mencukupi. Tersisa: {$item->stock_current} {$item->unit}.")
            );

            $before = $item->stock_current;
            $item->decrement('stock_current', $qty);

            return Transaction::create([
                'item_id'      => $item->id,
                'user_id'      => $userId,
                'type'         => 'out',
                'quantity'     => $qty,
                'stock_before' => $before,
                'stock_after'  => $item->fresh()->stock_current,
                'notes'        => $reason,
            ]);
        });
    }

    // Admin approve request
    public function approveRequest(StockRequest $stockRequest, int $adminId): void
    {
        DB::transaction(function () use ($stockRequest, $adminId) {
            $item = Item::lockForUpdate()->findOrFail($stockRequest->item_id);

            throw_if(
                $item->stock_current < $stockRequest->quantity_requested,
                new \Exception("Stok tidak mencukupi untuk disetujui.")
            );

            $before = $item->stock_current;
            $item->decrement('stock_current', $stockRequest->quantity_requested);

            $stockRequest->update([
                'status'      => 'approved',
                'approved_by' => $adminId,
                'approved_at' => now(),
            ]);

            Transaction::create([
                'item_id'        => $item->id,
                'user_id'        => $stockRequest->user_id,
                'type'           => 'out',
                'quantity'       => $stockRequest->quantity_requested,
                'stock_before'   => $before,
                'stock_after'    => $item->fresh()->stock_current,
                'reference_type' => StockRequest::class,
                'reference_id'   => $stockRequest->id,
            ]);
        });
    }

    // Admin tambah stok
    public function addStock(Item $item, int $qty, int $adminId, ?string $notes): Transaction
    {
        return DB::transaction(function () use ($item, $qty, $adminId, $notes) {
            $item   = Item::lockForUpdate()->findOrFail($item->id);
            $before = $item->stock_current;
            $item->increment('stock_current', $qty);

            return Transaction::create([
                'item_id'      => $item->id,
                'user_id'      => $adminId,
                'type'         => 'in',
                'quantity'     => $qty,
                'stock_before' => $before,
                'stock_after'  => $item->fresh()->stock_current,
                'notes'        => $notes,
            ]);
        });
    }
}
