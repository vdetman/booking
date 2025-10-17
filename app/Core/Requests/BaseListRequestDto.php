<?php

namespace App\Core\Requests;

class BaseListRequestDto
{
    protected int|null $page = null;
    protected int|null $limit = null;
    protected string|null $search = null;
    protected string|null $orderBy = null;

    public function getPage(): ?int
    {
        return $this->page;
    }

    public function getLimit(): ?int
    {
        return $this->limit;
    }

    public function getSearch(): ?string
    {
        return $this->search;
    }

    public function getOrderBy(): ?string
    {
        return $this->orderBy;
    }

    public function setPage(?int $page): static
    {
        $this->page = $page;
        return $this;
    }

    public function setLimit(?int $limit): static
    {
        $this->limit = $limit;
        return $this;
    }

    public function setSearch(?string $search): static
    {
        $this->search = $search;
        return $this;
    }

    public function setOrderBy(?string $orderBy): static
    {
        $this->orderBy = $orderBy;
        return $this;
    }
}
