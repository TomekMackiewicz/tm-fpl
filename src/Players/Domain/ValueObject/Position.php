<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\ValueObject;

enum Position: string
{
    case GOALKEEPER = 'GK';
    case DEFENDER = 'DEF';
    case MIDFIELDER = 'MID';
    case FORWARD = 'FWD';

    public function label(): string
    {
        return match ($this) {
            self::GOALKEEPER => 'Goalkeeper',
            self::DEFENDER => 'Defender',
            self::MIDFIELDER => 'Midfielder',
            self::FORWARD => 'Forward',
        };
    }
}
