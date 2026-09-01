<?php

declare(strict_types=1);

namespace Fpl\Players\Infrastructure\Specification;

use Fpl\Players\Domain\Specification\PlayerIsUniqueSpecificationInterface;
use Fpl\Players\Domain\ValueObject\PlayerName;
use Override;

final readonly class PlayerIsUniqueSpecification implements PlayerIsUniqueSpecificationInterface
{
    #[Override]
    public function isSatisfiedBy(PlayerName $name, string $clubId): bool
    {
        return true;

        // TODO
        // entityManager->createQuery(
        //     'SELECT COUNT(p.id) FROM Fantasy\PlayerCatalog\Infrastructure\Entity\PlayerEntity p 
        //      WHERE p.firstName = :firstName AND p.lastName = :lastName AND p.clubId = :clubId'
        // );

        // $query->setParameters([
        //     'firstName' => $name->firstName(),
        //     'lastName' => $name->lastName(),
        //     'clubId' => $clubId,
        // ]);

        // $count = (int) $query->getSingleScalarResult();

        // // Jeśli wynik to 0, kryterium unikalności jest spełnione (is satisfied)
        // return $count === 0;
    
    }
}
