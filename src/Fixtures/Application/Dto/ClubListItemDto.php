<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Dto;

final readonly class ClubListItemDto
{
    public function __construct(
        public string $id,
        public string $fullName,
        public string $shortName,
    ) {
    }
}
