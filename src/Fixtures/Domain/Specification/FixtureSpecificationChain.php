<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Specification;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

final readonly class FixtureSpecificationChain implements FixtureSpecificationChainInterface
{
    /**
     * @param iterable<FixtureSpecificationInterface> $specifications
     */
    public function __construct(
        #[AutowireIterator('fantasy.fixture_specification')] private iterable $specifications,
    ) {
    }

    public function isSatisfiedBy(Fixture $fixture): bool
    {
        foreach ($this->specifications as $specification) {
            $specification->isSatisfiedBy($fixture);
        }

        return true;
    }
}
