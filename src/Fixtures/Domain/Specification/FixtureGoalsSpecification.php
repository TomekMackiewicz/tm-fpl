<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Specification;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Fantasy\Fixtures\Domain\Exception\CannotSetScoreBeforeFixtureException;
use Fantasy\Fixtures\Domain\ValueObject\FixtureStatus;
use Psr\Clock\ClockInterface;

final readonly class FixtureGoalsSpecification implements FixtureSpecificationInterface
{
    public function __construct(
        private ClockInterface $clock,
    ) {
    }

    public function isSatisfiedBy(Fixture $fixture): bool
    {
        if (!$fixture->getScore()?->hasGoals()) {
            return true;
        }

        $hasStarted = $fixture->getMatchDate() <= $this->clock->now();
        $isPlayableStatus = in_array(
            $fixture->getStatus(),
            [FixtureStatus::LIVE, FixtureStatus::FINISHED],
            true,
        );

        if (!$hasStarted || !$isPlayableStatus) {
            throw CannotSetScoreBeforeFixtureException::forDate($fixture->getMAtchDate());
        }

        return true;
    }
}
