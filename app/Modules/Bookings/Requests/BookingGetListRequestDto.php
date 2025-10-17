<?php

namespace App\Modules\Bookings\Requests;

use App\Core\Requests\BaseListRequestDto;

class BookingGetListRequestDto extends BaseListRequestDto
{
    protected int|null $guideId = null;
    protected string|null $dateFrom = null;
    protected string|null $dateTo = null;

    public function getGuideId(): ?int
    {
        return $this->guideId;
    }

    public function getDateFrom(): ?string
    {
        return $this->dateFrom;
    }

    public function getDateTo(): ?string
    {
        return $this->dateTo;
    }

    public function setGuideId(?int $guideId): self
    {
        $this->guideId = $guideId;
        return $this;
    }

    public function setDateFrom(?string $dateFrom): self
    {
        $this->dateFrom = $dateFrom;
        return $this;
    }

    public function setDateTo(?string $dateTo): self
    {
        $this->dateTo = $dateTo;
        return $this;
    }
}
