<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockRequestResource extends JsonResource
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
            'request_number'     => $this->request_number,
            'status'             => $this->status,
            'status_label'       => match ($this->status) {
                'pending'  => 'Menunggu Persetujuan',
                'approved' => 'Disetujui',
                'rejected' => 'Ditolak',
                default    => $this->status,
            },
            'quantity_requested' => $this->quantity_requested,
            'reason'             => $this->reason,
            'notes'              => $this->notes,
            'item'               => new ItemResource($this->whenLoaded('item')),
            'user'               => [
                'id'       => $this->user->id,
                'name'     => $this->user->name,
                'division' => $this->user->division?->name,
            ],
            'approved_by'        => $this->approvedBy?->name,
            'approved_at'        => $this->approved_at?->toISOString(),
            'created_at'         => $this->created_at->toISOString(),
        ];
    }
}
