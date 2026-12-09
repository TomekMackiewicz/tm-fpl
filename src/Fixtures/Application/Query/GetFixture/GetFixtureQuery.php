<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Query\GetFixture;

final readonly class GetFixtureQuery
{
    public function __construct(
        public string $id,
    ) {
    }
}
