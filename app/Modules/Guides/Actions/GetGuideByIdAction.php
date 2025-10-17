<?php

namespace App\Modules\Guides\Actions;

use App\Modules\Guides\Models\Guide;

class GetGuideByIdAction
{
    public function __construct(protected int $guideId) {}

    public function execute(): ?Guide
    {
        return Guide::where('id', $this->guideId)
            ->where('is_active', true)
            ->first();
    }
}
