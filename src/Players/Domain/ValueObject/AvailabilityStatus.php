<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\ValueObject;

final readonly class AvailabilityStatus
{
    private function __construct(
        private string $statusType,
        private int $chanceOfPlaying,
        private ?int $expectedReturnGW = null,
        private ?string $description = null,
    ) {
    }

    public static function available(): self
    {
        return new self(StatusType::AVAILABLE->value, ChanceOfPlaying::AVAILABLE->value);
    }

    public static function custom(
        string $statusType,
        int $chanceOfPlaying,
        ?int $expectedReturnGW = null,
        ?string $description = null,
    ): self {
        return new self(
            $statusType,
            $chanceOfPlaying,
            $expectedReturnGW,
            $description,
        );
    }

    public function type(): string
    {
        return $this->statusType;
    }

    public function chance(): int
    {
        return $this->chanceOfPlaying;
    }

    public function expectedReturnGW(): ?int
    {
        return $this->expectedReturnGW;
    }

    public function description(): ?string
    {
        return $this->description;
    }

    public function isFullyAvailable(): bool
    {
        return ChanceOfPlaying::AVAILABLE->value === $this->chanceOfPlaying;
    }
}
