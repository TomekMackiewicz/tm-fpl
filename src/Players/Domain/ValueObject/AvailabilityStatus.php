<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\ValueObject;

final readonly class AvailabilityStatus
{
    private function __construct(
        private string $statusType, // TODO - enum: 'Injured', 'Suspended', 'Available', 'Doubtful'
        private int $chanceOfPlayingPercentage,
        // expected return GW
        private ?string $description = null,
    ) {
    }

    public static function available(): self
    {
        return new self('Available', 100);
    }

    public static function custom(string $statusType, int $chance, ?string $description = null): self
    {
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
        return 100 === $this->chanceOfPlayingPercentage;
    }
}
