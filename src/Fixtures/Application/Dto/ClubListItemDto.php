<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Dto;

use Symfony\Component\Uid\Uuid;

final readonly class ClubListItemDto
{
    public function __construct(
        public Uuid $id,
        public string $fullName,
        public string $shortName,
    ) {
    }
}
