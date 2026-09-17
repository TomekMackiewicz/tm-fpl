<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Query\GetPlayerList;

final readonly class GetPlayerListQuery
{
    public function __construct(
        public int $page = 1,
        public int $limit = 10,
    ) {
    }
}
