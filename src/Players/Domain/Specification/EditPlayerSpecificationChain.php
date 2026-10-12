<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

final readonly class EditPlayerSpecificationChain implements EditPlayerSpecificationChainInterface
{
    /**
     * @param iterable<EditPlayerSpecificationInterface> $specifications
     */
    public function __construct(
        #[AutowireIterator('fantasy.edit_player_specification')] private iterable $specifications,
    ) {
    }

    public function isSatisfiedBy(Player $player): bool
    {
        foreach ($this->specifications as $specification) {
            $specification->isSatisfiedBy($player);
        }

        return true;
    }
}
