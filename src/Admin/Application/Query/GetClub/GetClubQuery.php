<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Query\GetClub;

final readonly class GetClubQuery
{
    public function __construct(
        public string $id,
    ) {
    }
}
