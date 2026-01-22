<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CaseIndexResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'status'      => $this->status,
            'category'    => $this->category,
            'created_at'  => $this->created_at,
            'updated_at'  => $this->updated_at,
            'is_active'   => $this->active == 'T' ? 'Ativo' : 'Inativo',
        ];
    }
}
