<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Query\GetFixtureList;

final readonly class GetFixtureListQuery
{
    public function __construct(
        public int $page = 1,
        public int $limit = 10,
    ) {
    }
}
