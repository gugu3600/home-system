<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RegisterResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
             "id" => $this->id,
            "name" => $this->name,
            "password" => $this->password,
            "email" => $this->email,
            "phone" => $this->phone,
            "role" => $this->getRoleNames()->first(),
            "permissions" => $this->getAllPermissions()->pluck("name"),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
