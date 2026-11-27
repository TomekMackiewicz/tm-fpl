<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Specification;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag('fantasy.fixture_specification')]
interface FixtureSpecificationInterface
{
    public function isSatisfiedBy(Fixture $fixture): bool;
}
