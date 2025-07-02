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
        return [
            'id' => $this->id,
            'warga' => [
                'warga_id' => $this->warga->id,
                'warga_name' => $this->warga->name,

            ],
            'petugas' => $this->petugas ? [
                'petugas_id' => $this->petugas->id,
                'petugas_name' => $this->petugas->name,
            ] : null,
            'address' => [
                'street' => $this->address->street,
                'city' => $this->address->city,
                'latitude' => $this->address->latitude,
                'longitude' => $this->address->longitude,
            ],
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
