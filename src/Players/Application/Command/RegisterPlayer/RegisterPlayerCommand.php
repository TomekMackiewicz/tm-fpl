<?php

declare(strict_types=1);

namespace Fantasy\Players\Application\Command\RegisterPlayer;

use Symfony\Component\Uid\Uuid;

final readonly class RegisterPlayerCommand
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public ?string $displayName,
        public string $positionCode,
        public float $initialPrice,
        public Uuid $clubId,
        public string $statusType,
        public int $chanceOfPlaying,
        public ?int $expectedReturnGW = null,
        public ?string $description = null,
    ) {
    }
}
