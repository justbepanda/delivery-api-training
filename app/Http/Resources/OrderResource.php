<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'driver' => $this->driver ? [
                'id' => $this->driver->id,
                'name' => $this->driver->full_name,
            ] : null,
            'created_at' => $this->created_at->toDateTimeString(),
        ];
    }
}
