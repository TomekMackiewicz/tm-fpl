<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Query\GetPlayers;

final readonly class GetPlayersQuery
{
    public function __construct(
        public int $page,
        public int $limit,
    ) {
    }
}
