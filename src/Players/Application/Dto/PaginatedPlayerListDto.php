<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Dto;

final readonly class PaginatedPlayerListDto
{
    /**
     * @param PlayerListItemDto[] $items
     */
    public function __construct(
        public array $items,
        public int $totalItems,
        public int $currentPage,
        public int $limit,
    ) {
    }
}
