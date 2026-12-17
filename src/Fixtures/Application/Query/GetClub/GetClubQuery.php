<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Query\GetClub;

use Symfony\Component\Uid\Uuid;

final readonly class GetClubQuery
{
    public function __construct(
        public Uuid $id,
    ) {
    }
}
