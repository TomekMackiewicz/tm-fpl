<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Dto;

final readonly class PaginatedPlayerListDto
{
    /**
     * @param PlayerListItemDto[] $players
     */
    public function __construct(
        public array $players,
        public int $totalItems,
        public int $currentPage,
        public int $limit,
    ) {
    }
}
