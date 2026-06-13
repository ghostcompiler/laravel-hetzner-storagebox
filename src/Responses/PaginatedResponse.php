<?php

namespace GhostCompiler\Hetzner\StorageBox\Responses;

use GhostCompiler\Hetzner\StorageBox\DTOs\PaginationMeta;
use Illuminate\Support\Collection;

class PaginatedResponse
{
    public Collection $items;

    public PaginationMeta $pagination;

    public function __construct(Collection $items, PaginationMeta $pagination)
    {
        $this->items = $items;
        $this->pagination = $pagination;
    }
}
