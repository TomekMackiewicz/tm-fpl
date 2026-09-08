<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

final readonly class RegisterPlayerSpecificationChain implements RegisterPlayerSpecificationChainInterface
{
    /** @var iterable<RegisterPlayerSpecificationInterface> */
    private iterable $specifications;

    /**
     * @param iterable<RegisterPlayerSpecificationInterface> $specifications
     */
    public function __construct(
        #[AutowireIterator('fantasy.register_player_specification')] iterable $specifications,
    ) {
        $this->specifications = $specifications;
    }

    public function isSatisfiedBy(Player $player): bool
    {
        foreach ($this->specifications as $specification) {
            $specification->isSatisfiedBy($player);
        }

        return true;
    }
}
