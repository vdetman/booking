<?php

namespace App\Modules\Bookings\Actions;

use App\Modules\Bookings\BookingsModule;
use App\Modules\Bookings\Exceptions\BookingCreateException;
use App\Modules\Bookings\Exceptions\GuideHasBookingOnThisDateException;
use App\Modules\Bookings\Exceptions\TooManyParticipantsException;
use App\Modules\Bookings\Models\Booking;
use App\Modules\Bookings\Requests\BookingCreateRequestDto;
use App\Modules\Guides\Actions\GetGuideByIdAction;
use App\Modules\Guides\Exceptions\GuideNotFoundException;
use Throwable;

class BookingCreateAction
{
    public function __construct(protected BookingCreateRequestDto $dto) {}

    /**
     * @throws BookingCreateException
     * @throws GuideHasBookingOnThisDateException
     * @throws GuideNotFoundException
     * @throws TooManyParticipantsException
     */
    public function execute(): Booking
    {
        $this->_validate();

        try {
            $booking = new Booking();
            $booking->tour_name = $this->dto->getTourName();
            $booking->hunter_name = $this->dto->getHunterName();
            $booking->guide_id = $this->dto->getGuideId();
            $booking->date = $this->dto->getDate();
            $booking->participants_count = $this->dto->getParticipantsCount();
            $booking->saveOrFail();

            return $booking;

        } catch (Throwable $e) {
            throw new BookingCreateException($e->getMessage());
        }
    }

    /**
     * @throws GuideNotFoundException
     * @throws GuideHasBookingOnThisDateException
     * @throws TooManyParticipantsException
     */
    private function _validate(): void
    {
        // Проверяем существование гида
        $guide = (new GetGuideByIdAction($this->dto->getGuideId()))->execute();
        if (!$guide) {
            throw new GuideNotFoundException;
        }

        // Проверяем существование других броней на ту же дату
        $exists = Booking::query()
            ->where('guide_id', '=', $this->dto->getGuideId())
            ->where('date', '=', $this->dto->getDate())
            ->exists();
        if ($exists) {
            throw new GuideHasBookingOnThisDateException;
        }

        // Проверяем макс. кол-во участников
        if ($this->dto->getParticipantsCount() > BookingsModule::MAX_PARTICIPANTS_COUNT) {
            throw new TooManyParticipantsException;
        }
    }
}
