<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Query\GetFixture;

use Symfony\Component\Uid\Uuid;

final readonly class GetFixtureQuery
{
    public function __construct(
        public Uuid $id,
    ) {
    }
}
