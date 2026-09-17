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
        public int $price_in_tenths,
        public string $availability_status,
        public int $chance_of_playing,
    ) {
    }
}
