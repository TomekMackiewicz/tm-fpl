<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Query\GetPlayer;

use Symfony\Component\Uid\Uuid;

final readonly class GetPlayerQuery
{
    public function __construct(
        public Uuid $id,
    ) {
    }
}
