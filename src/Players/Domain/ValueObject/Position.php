<?php

declare(strict_types=1);

namespace Fpl\Players\Domain\ValueObject;

enum Position: string
{
    case GOALKEEPER = 'GK';
    case DEFENDER = 'DEF';
    case MIDFIELDER = 'MID';
    case FORWARD = 'FWD';
}
