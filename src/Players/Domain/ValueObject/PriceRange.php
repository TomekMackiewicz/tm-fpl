<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\ValueObject;

enum PriceRange: int
{
    case MIN = 35;
    case MAX = 150;
}
