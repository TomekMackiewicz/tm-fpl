<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Specification;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Fantasy\Fixtures\Domain\Exception\CannotFinishFixtureTooEarlyException;
use Fantasy\Fixtures\Domain\Exception\CannotPostponePastFixtureException;
use Fantasy\Fixtures\Domain\Exception\CannotScheduleFixtureInPastException;
use Fantasy\Fixtures\Domain\Exception\CannotSetLiveForExpiredFixtureException;
use Fantasy\Fixtures\Domain\ValueObject\FixtureStatus;
use Psr\Clock\ClockInterface;

final readonly class FixtureStatusSpecification implements FixtureSpecificationInterface
{
    public function __construct(
        private ClockInterface $clock,
    ) {
    }

    public function isSatisfiedBy(Fixture $fixture): bool
    {
        $now = $this->clock->now();
        $matchDate = $fixture->getMatchDate();
        $matchEndDate = $matchDate->modify('+90 minutes');

        match ($fixture->getStatus()) {
            FixtureStatus::SCHEDULED => $matchDate < $now
                ? throw CannotScheduleFixtureInPastException::forDate($matchDate) : null,
            FixtureStatus::LIVE => $matchEndDate < $now
                ? throw CannotSetLiveForExpiredFixtureException::forDate($matchDate) : null,
            FixtureStatus::FINISHED => $matchEndDate > $now
                ? throw CannotFinishFixtureTooEarlyException::forDate($matchDate) : null,
            FixtureStatus::POSTPONED => $matchDate < $now
                ? throw CannotPostponePastFixtureException::forDate($matchDate) : null,
        };

        return true;
    }
}
