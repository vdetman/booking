<?php

namespace App\Http\Api\Resources\Guides;

use App\Modules\Guides\Models\Guide;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    properties: [
        new OA\Property(property: "id", type: "integer", example: '1'),
        new OA\Property(property: "experience_years", type: "integer", example: '5'),
        new OA\Property(property: "name", type: "string", example: 'Серёга 4x4'),
        new OA\Property(property: "is_active", type: "boolean", example: true),
    ]
)]
class RGuide extends JsonResource
{
    public function __construct(Guide $resource)
    {
        parent::__construct($resource);
    }

    public function toArray($request): array
    {
        /** @var Guide $r */
        $r = $this->resource;
        return [
            'id' => $r->id,
            'experience_years' => $r->experience_years,
            'name' => $r->name,
            'is_active' => $r->is_active,
        ];
    }
}
