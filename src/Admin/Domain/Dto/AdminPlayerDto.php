<?php

declare(strict_types=1);

namespace Fantasy\Admin\Domain\Dto;

final class AdminPlayerDto
{
    public function __construct(
        public string $id = '',
        public string $firstName = '',
        public string $lastName = '',
        public string $position = '',
        public int $priceInTenths = 0,
        public string $availabilityStatus = '',
        public int $chanceOfPlaying = 0,
        public ?string $clubId = null,
        public ?string $clubName = null,
    ) {
    }
}
