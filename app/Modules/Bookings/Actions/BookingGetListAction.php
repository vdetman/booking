<?php

namespace App\Modules\Bookings\Actions;

use App\Helpers\StringHelper;
use App\Modules\Bookings\Models\Booking;
use App\Modules\Bookings\Requests\BookingGetListRequestDto;
use Illuminate\Support\Collection;

class BookingGetListAction
{
    public function __construct(protected BookingGetListRequestDto $dto) {}

    public function execute(): Collection
    {
        $query = Booking::with('guide');

        if (!is_null($this->dto->getGuideId())) {
            $query->where('guide_id', '=', $this->dto->getGuideId());
        }

        if ($this->dto->getDateFrom()) {
            $query->where('date', '>=', $this->dto->getDateFrom());
        }

        if ($this->dto->getDateTo()) {
            $query->where('date', '<=', $this->dto->getDateTo());
        }

        if ($this->dto->getSearch()) {
            $query->whereRaw(StringHelper::whereLikeRaw([
                'tour_name',
                'hunter_name',
            ], $this->dto->getSearch()));
        }

        $query->orderBy('date', 'desc');

        return $query->get();
    }
}
