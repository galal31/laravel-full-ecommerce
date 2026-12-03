<?php

namespace App\Http\Resources\Api\Website;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'is_active' => (bool) $this->is_active,
            'country_id' => $this->whenLoaded('country',fn()=>$this->country?->name),
            'governorate_id' => $this->whenLoaded('governrate',fn()=>$this->governrate?->name),
            'city_id' => $this->whenLoaded('city',fn()=>$this->city?->name),
        ];
    }
}
