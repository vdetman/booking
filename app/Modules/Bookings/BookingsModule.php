<?php

namespace App\Modules\Bookings;

use App\Modules\Bookings\Actions\BookingCreateAction;
use App\Modules\Bookings\Actions\BookingGetListAction;
use App\Modules\Bookings\Exceptions\BookingCreateException;
use App\Modules\Bookings\Exceptions\GuideHasBookingOnThisDateException;
use App\Modules\Bookings\Exceptions\TooManyParticipantsException;
use App\Modules\Bookings\Models\Booking;
use App\Modules\Bookings\Requests\BookingCreateRequestDto;
use App\Modules\Bookings\Requests\BookingGetListRequestDto;
use App\Modules\Guides\Exceptions\GuideNotFoundException;
use Illuminate\Support\Collection;

class BookingsModule
{
    const MAX_PARTICIPANTS_COUNT = 10;

    public static function getList(BookingGetListRequestDto $dto): Collection
    {
        return (new BookingGetListAction($dto))->execute();
    }

    /**
     * @throws GuideNotFoundException
     * @throws BookingCreateException
     * @throws TooManyParticipantsException
     * @throws GuideHasBookingOnThisDateException
     */
    public static function create(BookingCreateRequestDto $dto): Booking
    {
        return (new BookingCreateAction($dto))->execute();
    }
}
