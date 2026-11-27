<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Specification;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;

interface FixtureSpecificationChainInterface
{
    public function isSatisfiedBy(Fixture $fixture): bool;
}
