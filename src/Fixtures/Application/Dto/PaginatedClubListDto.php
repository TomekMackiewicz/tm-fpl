<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Dto;

final readonly class PaginatedClubListDto
{
    /**
     * @param ClubListItemDto[] $clubs
     */
    public function __construct(
        public array $clubs,
        public int $totalItems,
        public int $currentPage,
        public int $limit,
    ) {
    }
}
