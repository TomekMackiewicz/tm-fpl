<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Aggregate;

use Fantasy\Fixtures\Domain\Exception\FixtureValidationException;
use Fantasy\Fixtures\Domain\Specification\FixtureSpecificationChainInterface;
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

    public function edit(
        Uuid $gameweekId,
        Uuid $homeClubId,
        Uuid $awayClubId,
        \DateTimeImmutable $matchDate,
        FixtureStatus $status,
        ?Score $score = null,
    ): void {
        $this->gameweekId = $gameweekId;
        $this->homeClubId = $homeClubId;
        $this->awayClubId = $awayClubId;
        $this->matchDate = $matchDate;
        $this->status = $status;
        $this->score = $score;
    }

    public function validate(FixtureSpecificationChainInterface $specificationChain): void
    {
        try {
            $specificationChain->isSatisfiedBy($this);
        } catch (\Exception $e) {
            throw new FixtureValidationException(sprintf('fixture.error. Reason: %s', $e->getMessage()), $e->getCode(), $e);
        }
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
