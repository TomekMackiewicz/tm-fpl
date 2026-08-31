<?php

declare(strict_types=1);

namespace Fpl\Players\Domain\ValueObject;

use InvalidArgumentException;

final readonly class Price
{
    private const int MIN_PRICE = 35; // 3.5m
    private const int MAX_PRICE = 150; // 15.0m

    private function __construct(
        private int $valueInTenths
    ) {
    }

    public static function fromFloat(float $value): self
    {
        $tenths = (int) round($value * 10);
        
        if ($tenths < self::MIN_PRICE || $tenths > self::MAX_PRICE) {
            throw new InvalidArgumentException(
                sprintf('Cena musi mieścić się w przedziale od 3.5 do 15.0. Podano: %f', $value)
            );
        }

        return new self($tenths);
    }

    public function toFloat(): float
    {
        return $this->valueInTenths / 10;
    }

    public function equals(self$other): bool
    {
        return $this->valueInTenths === $other->valueInTenths;
    }
}
