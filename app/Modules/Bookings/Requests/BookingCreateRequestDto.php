<?php

namespace App\Modules\Bookings\Requests;

class BookingCreateRequestDto
{
    protected string $tourName;
    protected string $hunterName;
    protected int $guideId;
    protected string $date;
    protected int $participantsCount;

    public function __construct(
        string $tourName,
        string $hunterName,
        int $guideId,
        string $date,
        int $participantsCount
    ) {
        $this->tourName = $tourName;
        $this->hunterName = $hunterName;
        $this->guideId = $guideId;
        $this->date = $date;
        $this->participantsCount = $participantsCount;
    }

    public function getTourName(): string
    {
        return $this->tourName;
    }

    public function getHunterName(): string
    {
        return $this->hunterName;
    }

    public function getGuideId(): int
    {
        return $this->guideId;
    }

    public function getDate(): string
    {
        return $this->date;
    }

    public function getParticipantsCount(): int
    {
        return $this->participantsCount;
    }
}
