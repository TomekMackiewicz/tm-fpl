<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Query\GetPlayerList;

final readonly class GetPlayerListQuery
{
    /**
     * @param array<string, int|string|null> $filters
     */
    public function __construct(
        public int $page = 1,
        public int $limit = 10,
        public array $filters = [],
    ) {
    }
}
