<?php

declare(strict_types=1);

namespace Fantasy\Admin\Domain\Dto;

final readonly class PaginatedAdminFixtureDto
{
    /**
     * @param AdminFixtureDto[] $fixtures
     */
    public function __construct(
        public array $fixtures,
        public int $totalItems,
        public int $currentPage,
        public int $limit,
    ) {
    }

    public function getTotalPages(): int
    {
        return (int) ceil($this->totalItems / $this->limit);
    }
}
