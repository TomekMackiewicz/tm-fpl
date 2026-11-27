<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Specification;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;

// use Fantasy\Fixtures\Domain\Exception\GameWeekEmptyException;

final readonly class FixtureGameweekSpecification implements FixtureSpecificationInterface
{
    public function isSatisfiedBy(Fixture $fixture): bool
    {
        return true; // TODO - replace when actual gameweek ready
    }
}
