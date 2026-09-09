<?php

declare(strict_types=1);

namespace Fantasy\Players\Infrastructure\Specification;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\DuplicatePlayerException;
use Fantasy\Players\Domain\Specification\PlayerIsUniqueSpecificationInterface;
use Fantasy\Players\Domain\Specification\RegisterPlayerSpecificationInterface;

final readonly class PlayerIsUniqueSpecification implements PlayerIsUniqueSpecificationInterface, RegisterPlayerSpecificationInterface
{
    public function __construct(
        private Connection $connection,
    ) {
    }

    /**
     * @throws \RuntimeException
     */
    #[\Override]
    public function isSatisfiedBy(Player $player): bool
    {
        $qB = $this->connection->createQueryBuilder();
        $qB
            ->select('id')
            ->from('players', 'p')
            ->where('p.first_name = :firstName')
            ->andWhere('p.last_name = :lastName')
            ->andWhere('p.club_id = :clubId')
            ->setParameter('firstName', $player->getName()->firstName())
            ->setParameter('lastName', $player->getName()->lastName())
            ->setParameter('clubId', $player->getClubId());

        try {
            $result = $qB->executeQuery();
            $count = (int) $result->rowCount();
        } catch (Exception $e) {
            throw new \RuntimeException('Error fetching user data: '.$e->getMessage(), $e->getCode(), $e);
        }

        if ($count > 0) {
            throw DuplicatePlayerException::forPlayer($player->getName(), $player->getClubId()->toRfc4122());
        }

        return true;
    }
}
