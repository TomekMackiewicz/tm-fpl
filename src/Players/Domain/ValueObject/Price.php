<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\ValueObject;

final readonly class Price
{
    private function __construct(
        private int $valueInTenths,
    ) {
    }

    public function inTenths(): int
    {
        return $this->valueInTenths;
    }

    public static function fromFloat(float $value): self
    {
        return new self((int) round($value * 10));
    }

    public static function fromInt(int $value): self
    {
        return new self($value);
    }

    public function toFloat(): float
    {
        return $this->valueInTenths / 10;
    }

    public function equals(self $other): bool
    {
        return $this->valueInTenths === $other->valueInTenths;
    }
}
