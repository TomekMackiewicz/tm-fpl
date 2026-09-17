<?php

declare(strict_types=1);

namespace Fantasy\Admin\Domain\Dto;

final readonly class PaginatedAdminPlayerDto
{
    /**
     * @param AdminPlayerDto[] $players
     */
    public function __construct(
        public array $players,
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
