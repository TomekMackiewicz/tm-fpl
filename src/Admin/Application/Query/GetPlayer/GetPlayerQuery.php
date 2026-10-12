<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Query\GetPlayer;

final readonly class GetPlayerQuery
{
    public function __construct(
        public string $id,
    ) {
    }
}
