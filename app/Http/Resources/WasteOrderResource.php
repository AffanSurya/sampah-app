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
        $totalnasabahPoints = $this->orderItems->sum('nasabah_points');
        $totalPetugasPoints = $this->orderItems->sum('petugas_points');

        return [
            'id' => (string) $this->id,
            'date' => $this->created_at->format('Y-m-d'),
            'status' => $this->status,
            'weight' => $weights,
            'total_weight' => array_sum($weights),
            'nasabah_points' => $totalnasabahPoints,
            'petugas_points' => $totalPetugasPoints,
            'location' => $this->location,
            'wasteCategory' => $categories,
            'nasabah_id' => $this->nasabah_id,
            'petugas_id' => $this->petugas_id,
            'address_id' => $this->address_id,
            'nasabah_name' => $this->nasabah?->name,
            'petugas_name' => $this->petugas?->name,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
