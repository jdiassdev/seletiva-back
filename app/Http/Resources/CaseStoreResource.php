<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class CaseStoreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'is_active'   => $this->active == 'T' ? 'Ativo' : 'Inativo',
            'category'    => $this->category->name ?? 'Cateogia não informada',
            'created_at'  => $this->created_at->toDateTimeString(),
        ];
    }
}
