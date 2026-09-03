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
}
