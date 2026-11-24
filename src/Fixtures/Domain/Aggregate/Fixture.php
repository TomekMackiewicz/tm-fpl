<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Aggregate;

use Fantasy\Fixtures\Domain\ValueObject\FixtureStatus;
use Fantasy\Fixtures\Domain\ValueObject\Score;

class Fixture
{
    // private readonly ?int $id;

    private function __construct(
        private readonly int $gameweekId,
        private readonly int $homeClubId,
        private readonly int $awayClubId,
        private readonly \DateTimeImmutable $matchDate,
        private readonly FixtureStatus $status,
        private readonly Score $score,
    ) {
    }

    public static function register(
        int $gameweekId,
        int $homeClubId,
        int $awayClubId,
        \DateTimeImmutable $matchDate,
        FixtureStatus $status,
        Score $score,
    ): self {
        return new self(
            $gameweekId,
            $homeClubId,
            $awayClubId,
            $matchDate,
            $status,
            $score,
        );
    }

    // public function getId(): int
    // {
    //     return $this->id;
    // }

    public function getGameweekId(): int
    {
        return $this->gameweekId;
    }

    public function getHomeClubId(): int
    {
        return $this->homeClubId;
    }

    public function getAwayClubId(): int
    {
        return $this->awayClubId;
    }

    public function getMAtchDate(): \DateTimeImmutable
    {
        return $this->matchDate;
    }

    public function getStatus(): FixtureStatus
    {
        return $this->status;
    }

    public function getScore(): Score
    {
        return $this->score;
    }
}
