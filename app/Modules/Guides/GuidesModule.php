<?php

namespace App\Modules\Guides;

use App\Modules\Guides\Actions\GuideGetListAction;
use App\Modules\Guides\Requests\GuideGetListRequestDto;
use Illuminate\Support\Collection;

class GuidesModule
{
    public static function getList(GuideGetListRequestDto $dto): Collection
    {
        return (new GuideGetListAction($dto))->execute();
    }
}
