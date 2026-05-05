<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'type'         => $this->type,
            'type_label'   => $this->type === 'in' ? 'Stok Masuk' : 'Stok Keluar',
            'quantity'     => $this->quantity,
            'stock_before' => $this->stock_before,
            'stock_after'  => $this->stock_after,
            'notes'        => $this->notes,
            'item'         => new ItemResource($this->whenLoaded('item')),
            'user'         => $this->user->name,
            'created_at'   => $this->created_at->toISOString(),
        ];
    }
}
