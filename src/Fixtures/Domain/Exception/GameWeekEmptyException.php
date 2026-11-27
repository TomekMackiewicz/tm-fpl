<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Exception;

final class GameWeekEmptyException extends \DomainException
{
    public static function gameWeekEmpty(): self
    {
        return new self('fixture.game_week_empty');
    }
}
