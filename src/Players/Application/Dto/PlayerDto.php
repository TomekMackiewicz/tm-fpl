<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Dto;

use Symfony\Component\Uid\Uuid;

final readonly class PlayerDto
{
    public function __construct(
        public string $id,
        public string $firstName,
        public string $lastName,
        public string $position,
        public int $priceInTenths,
        public string $availabilityStatus,
        public int $chanceOfPlaying,
        public ?Uuid $clubId = null, // TODO - why Uuid? String?
    ) {
    }
}
