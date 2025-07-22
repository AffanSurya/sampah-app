<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WasteOrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $weights = $this->resource->orderItems->pluck('weight')->toArray();
        $categories = $this->resource->orderItems->pluck('category')->toArray();
        $totalnasabahSaldo = $this->resource->orderItems->sum('nasabah_saldo');


        return [
            'id' => (string) $this->resource->id,
            'date' => $this->resource->created_at->format('Y-m-d'),
            'status' => $this->resource->status,
            'weight' => $weights,
            'total_weight' => array_sum($weights),
            'nasabah_saldo' => $totalnasabahSaldo,

            'location' => $this->resource->location,
            'wasteCategory' => $categories,
            'nasabah_id' => $this->resource->nasabah_id,
            'petugas_id' => $this->resource->petugas_id,
            'address_id' => $this->resource->address_id,
            'nasabah_name' => $this->resource->nasabah?->name,
            'petugas_name' => $this->resource->petugas?->name,
            'created_at' => $this->resource->created_at,
            'updated_at' => $this->resource->updated_at,
        ];
    }
}
