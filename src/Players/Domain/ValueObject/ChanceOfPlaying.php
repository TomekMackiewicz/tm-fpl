<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\ValueObject;

enum ChanceOfPlaying: int
{
    case OUT = 0;
    case DOUBTFULL = 25;
    case QUESTIONABLE = 50;
    case PROBABLE = 75;
    case AVAILABLE = 100;

    public function label(): int
    {
        return match ($this) {
            self::OUT => 0,
            self::DOUBTFULL => 25,
            self::QUESTIONABLE => 50,
            self::PROBABLE => 75,
            self::AVAILABLE => 100,
        };
    }
}
