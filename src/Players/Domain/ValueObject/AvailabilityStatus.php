<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\ValueObject;

use DomainException;

final readonly class AvailabilityStatus
{
    private const array ALLOWED_PERCENTAGES = [0, 25, 50, 75, 100];

    private function __construct(
        private string $statusType, // np. 'Injured', 'Suspended', 'Available', 'Doubtful'
        private int $chanceOfPlayingPercentage,
        private ?string $description = null // np. "Kontuzja uda - powrót za 2 tygodnie"
    ) {}

    public static function available(): self
    {
        return new self('Available', 100);
    }

    public static function custom(string $statusType, int $chance, ?string $description = null): self
    {
        if (!in_array($chance, self::ALLOWED_PERCENTAGES, true)) {
            throw new DomainException('Szansa na występ musi wynosić: 0, 25, 50, 75 lub 100 procent.');
        }

        return new self(trim($statusType), $chance, $description);
    }

    public function chance(): int
    {
        return $this->chanceOfPlayingPercentage;
    }

    public function type(): string
    {
        return $this->statusType;
    }

    public function description(): ?string
    {
        return $this->description;
    }

    public function isFullyAvailable(): bool
    {
        return $this->chanceOfPlayingPercentage === 100;
    }
}
