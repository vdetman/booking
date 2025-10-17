<?php

namespace App\Http\Api\Resources\Guides;

use Illuminate\Http\Resources\Json\ResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Schema(
    type: "array",
    items: new OA\Items(ref: RGuide::class)
)]
class RGuideCollection extends ResourceCollection
{
    public $collects = RGuide::class;
}
