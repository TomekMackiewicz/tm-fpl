<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Aggregate;

use Fantasy\Fixtures\Domain\ValueObject\FixtureStatus;
use Fantasy\Fixtures\Domain\ValueObject\Score;
use Symfony\Component\Uid\Uuid;

class Fixture
{
    private readonly Uuid $id;

    private function __construct(
        private Uuid $gameweekId,
        private Uuid $homeClubId,
        private Uuid $awayClubId,
        private \DateTimeImmutable $matchDate,
        private FixtureStatus $status,
        private ?Score $score = null,
    ) {
        $this->id = Uuid::v7();
    }

    public static function register(
        Uuid $gameweekId,
        Uuid $homeClubId,
        Uuid $awayClubId,
        \DateTimeImmutable $matchDate,
        FixtureStatus $status,
        ?Score $score = null,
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

    public function validate(Fixture $fixture): void
    {
        // TODO
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getGameweekId(): Uuid
    {
        return $this->gameweekId;
    }

    public function getHomeClubId(): Uuid
    {
        return $this->homeClubId;
    }

    public function getAwayClubId(): Uuid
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

    public function getScore(): ?Score
    {
        if (!$this->score instanceof Score || !isset($this->score->homeGoals, $this->score->awayGoals)) {
            return null;
        }

        return $this->score;
    }
}
