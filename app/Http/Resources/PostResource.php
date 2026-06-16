<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "p_id" => $this->id,
            "p_user" => new UserResource($this->user),
            "p_title" => $this->title,
            "p_content" => $this->content
        ];
    }
}
