<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Exception;

final class PlayerPriceOutOfRangeException extends \DomainException
{
    public static function priceOutOfRange(): self
    {
        return new self('player.registration.price_out_of_range');
    }
}
