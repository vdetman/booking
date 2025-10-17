<?php

namespace App\Modules\Guides\Actions;

use App\Helpers\StringHelper;
use App\Modules\Guides\Models\Guide;
use App\Modules\Guides\Requests\GuideGetListRequestDto;
use Illuminate\Support\Collection;

class GuideGetListAction
{
    public function __construct(protected GuideGetListRequestDto $dto) {}

    public function execute(): Collection
    {
        $query = Guide::query();

        if (!is_null($this->dto->getIsActive())) {
            $query->where('is_active', '=', $this->dto->getIsActive());
        }

        if ($this->dto->getSearch()) {
            $query->whereRaw(StringHelper::whereLikeRaw([
                'name',
            ], $this->dto->getSearch()));
        }

        if (!is_null($this->dto->getMinExperience())) {
            $query->where('experience_years', '>=', $this->dto->getMinExperience());
        }

        return $query->get();
    }
}
