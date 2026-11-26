<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Dto;

final readonly class PaginatedFixtureListDto
{
    /**
     * @param FixtureListItemDto[] $fixtures
     */
    public function __construct(
        public array $fixtures,
        public int $totalItems,
        public int $currentPage,
        public int $limit,
    ) {
    }
}
