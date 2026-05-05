<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                 => $this->id,
            'code'               => $this->code,
            'name'               => $this->name,
            'unit'               => $this->unit,
            'stock_current'      => $this->stock_current,
            'stock_minimum'      => $this->stock_minimum,
            'is_low_stock'       => $this->is_low_stock,
            'requires_approval'  => $this->category->requires_approval,
            'category'           => new CategoryResource($this->whenLoaded('category')),
            'updated_at'         => $this->updated_at->toISOString(),
        ];
    }
}
