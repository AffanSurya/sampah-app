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
        $weights = $this->orderItems->pluck('weight')->toArray();
        $categories = $this->orderItems->pluck('category')->toArray();
        $totalWargaPoints = $this->orderItems->sum('warga_points');
        $totalPetugasPoints = $this->orderItems->sum('petugas_points');

        return [
            'id' => (string) $this->id,
            'date' => $this->created_at->format('Y-m-d'),
            'status' => $this->status,
            'weight' => $weights,
            'total_weight' => array_sum($weights),
            'warga_points' => $totalWargaPoints,
            'petugas_points' => $totalPetugasPoints,
            'location' => $this->location,
            'wasteCategory' => $categories,
            'warga_id' => $this->warga_id,
            'petugas_id' => $this->petugas_id,
            'address_id' => $this->address_id,
            'warga_name' => $this->warga?->name,
            'petugas_name' => $this->petugas?->name,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
