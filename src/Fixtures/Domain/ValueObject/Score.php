<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\ValueObject;

final readonly class Score
{
    public function __construct(
        public int $homeGoals,
        public int $awayGoals,
    ) {
        if ($homeGoals < 0 || $awayGoals < 0) {
            throw new \InvalidArgumentException('Goals value cannot be less than zero');
        }
    }

    public static function zero(): self
    {
        return new self(0, 0);
    }

    public function homeGoals(): int
    {
        return $this->homeGoals;
    }

    public function awayGoals(): int
    {
        return $this->awayGoals;
    }

    public function hasGoals(): bool
    {
        return $this->homeGoals > 0 || $this->awayGoals > 0;
    }

    public function isDraw(): bool
    {
        return $this->homeGoals === $this->awayGoals;
    }

    public function isHomeWin(): bool
    {
        return $this->homeGoals > $this->awayGoals;
    }

    public function isAwayWin(): bool
    {
        return $this->awayGoals > $this->homeGoals;
    }

    public static function from(?int $homeGoals, ?int $awayGoals): self
    {
        // if (
        //     filter_var($homeGoals, FILTER_VALIDATE_INT) === false
        //     || filter_var($awayGoals, FILTER_VALIDATE_INT) === false
        // ) {
        //     throw new \InvalidArgumentException('Goals values must be valid integers');
        // }

        return new self((int) $homeGoals, (int) $awayGoals);
    }

    public function toString(): string
    {
        return sprintf('%d:%d', $this->homeGoals, $this->awayGoals);
    }
}
