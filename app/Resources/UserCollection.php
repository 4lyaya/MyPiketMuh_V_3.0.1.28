<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class UserCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'success' => true,
            'data' => $this->collection,
            'meta' => [
                'count' => $this->count(),
            ],
        ];
    }
}
