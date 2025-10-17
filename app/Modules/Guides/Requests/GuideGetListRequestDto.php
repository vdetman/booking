<?php

namespace App\Modules\Guides\Requests;


use App\Core\Requests\BaseListRequestDto;

class GuideGetListRequestDto extends BaseListRequestDto
{
    protected bool|null $isActive = null;
    protected int|null $minExperience = null;

    public function getIsActive(): ?bool
    {
        return $this->isActive;
    }

    public function getMinExperience(): ?int
    {
        return $this->minExperience;
    }

    public function setIsActive(?bool $isActive): self
    {
        $this->isActive = $isActive;
        return $this;
    }

    public function setMinExperience(?int $minExperience): self
    {
        $this->minExperience = $minExperience;
        return $this;
    }
}
