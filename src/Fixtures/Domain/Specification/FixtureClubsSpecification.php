<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Specification;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Fantasy\Fixtures\Domain\Exception\CannotPlayAgainstSelfException;

final readonly class FixtureClubsSpecification implements FixtureSpecificationInterface
{
    public function isSatisfiedBy(Fixture $fixture): bool
    {
        if ($fixture->getHomeClubId()->toString() === $fixture->getAwayClubId()->toString()) {
            throw CannotPlayAgainstSelfException::cannotPlayAgainstSelf();
        }

        return true;
    }
}
