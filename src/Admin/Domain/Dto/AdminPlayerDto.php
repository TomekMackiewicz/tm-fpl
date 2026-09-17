<?php

declare(strict_types=1);

namespace Fantasy\Admin\Domain\Dto;

final readonly class AdminPlayerDto
{
    public function __construct(
        public string $id,
        public string $firstName,
        public string $lastName,
        public string $position,
        public int $priceInTenths,
        public string $availabilityStatus,
        public int $chanceOfPlaying,
    ) {
    }
}
