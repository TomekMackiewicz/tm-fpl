<?php

declare(strict_types=1);

namespace Fantasy\Players\Infrastructure\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\ValueObject\StatusType;
use Symfony\Component\Uid\Uuid;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

final readonly class PlayerRepository implements PlayerRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private EventDispatcherInterface $eventDispatcher,
    ) {
    }

    public function get(Uuid $id): Player
    {
        $player = $this->entityManager->find(Player::class, $id);

        if (!$player instanceof Player) {
            throw PlayerNotFoundException::forId($id);
        }

        return $player;
    }

    /**
     * @param array<string, int|string|null> $filters
     *
     * @return array<int, array{
     *  id: string,
     *  first_name: string,
     *  last_name: string,
     *  position: string,
     *  price_in_tenths: int,
     *  availability_status: string,
     *  chance_of_playing: int,
     *  full_name: ?string
     * }>
     */
    public function getListForAdminPanel(int $page, int $limit, array $filters): array
    {
        $offset = ($page - 1) * $limit;
        $parameters = [
            'limit' => $limit,
            'offset' => $offset,
        ];
        $types = [
            'limit' => \Doctrine\DBAL\ParameterType::INTEGER,
            'offset' => \Doctrine\DBAL\ParameterType::INTEGER,
        ];

        $filtersQuery = '';
        if (!empty($filters['lastName'])) {
            $filtersQuery .= ' AND p.last_name LIKE :lastName';
            $parameters['lastName'] = '%'.$filters['lastName'].'%';
            $types['lastName'] = \Doctrine\DBAL\ParameterType::STRING;
        }
        if (!empty($filters['position'])) {
            $filtersQuery .= ' AND p.position = :position';
            $parameters['position'] = $filters['position'];
            $types['position'] = \Doctrine\DBAL\ParameterType::STRING;
        }
        if (null !== $filters['priceMin']) {
            $filtersQuery .= ' AND p.price_in_tenths >= :priceMin';
            $parameters['priceMin'] = $filters['priceMin'];
            $types['priceMin'] = \Doctrine\DBAL\ParameterType::INTEGER;
        }
        if (null !== $filters['priceMax']) {
            $filtersQuery .= ' AND p.price_in_tenths <= :priceMax';
            $parameters['priceMax'] = $filters['priceMax'];
            $types['priceMax'] = \Doctrine\DBAL\ParameterType::INTEGER;
        }
        if (!empty($filters['availability']) && is_string($filters['availability'])) {
            $filtersQuery .= ' AND p.availability_status = :availability';
            $parameters['availability'] = StatusType::tryFromName($filters['availability'])?->value;
            $types['availability'] = \Doctrine\DBAL\ParameterType::STRING;
        }
        if (!empty($filters['clubId'])) {
            $filtersQuery .= ' AND c.id = :clubId';
            $parameters['clubId'] = $filters['clubId'];
            $types['clubId'] = \Doctrine\DBAL\ParameterType::INTEGER;
        }

        // @phpstan-ignore-next-line
        return $this->entityManager->getConnection()->fetchAllAssociative(
            sprintf('SELECT
                p.id,
                p.first_name,
                p.last_name,
                p.position,
                p.price_in_tenths,
                p.availability_status,
                p.chance_of_playing,
                c.full_name
            FROM players AS p
            LEFT JOIN clubs AS c ON c.id = p.club_id
            WHERE 1 = 1
            %s
            LIMIT :limit OFFSET :offset', $filtersQuery),
            $parameters,
            $types,
        );
    }

    /**
     * @param array<string, int|string|null> $filters
     */
    public function countForAdminPanel(array $filters): int
    {
        $parameters = [];
        $filtersQuery = '';
        $types = [];

        if (!empty($filters['lastName'])) {
            $filtersQuery .= ' AND p.last_name LIKE :lastName';
            $parameters['lastName'] = '%'.$filters['lastName'].'%';
            $types['lastName'] = \Doctrine\DBAL\ParameterType::STRING;
        }
        if (!empty($filters['position'])) {
            $filtersQuery .= ' AND p.position = :position';
            $parameters['position'] = $filters['position'];
            $types['position'] = \Doctrine\DBAL\ParameterType::STRING;
        }
        if (null !== $filters['priceMin']) {
            $filtersQuery .= ' AND p.price_in_tenths >= :priceMin';
            $parameters['priceMin'] = $filters['priceMin'];
            $types['priceMin'] = \Doctrine\DBAL\ParameterType::INTEGER;
        }
        if (null !== $filters['priceMax']) {
            $filtersQuery .= ' AND p.price_in_tenths <= :priceMax';
            $parameters['priceMax'] = $filters['priceMax'];
            $types['priceMax'] = \Doctrine\DBAL\ParameterType::INTEGER;
        }
        if (!empty($filters['availability']) && is_string($filters['availability'])) {
            $filtersQuery .= ' AND p.availability_status = :availability';
            $parameters['availability'] = StatusType::tryFromName($filters['availability'])?->value;
            $types['availability'] = \Doctrine\DBAL\ParameterType::STRING;
        }
        if (!empty($filters['clubId'])) {
            $filtersQuery .= ' AND c.id = :clubId';
            $parameters['clubId'] = $filters['clubId'];
            $types['clubId'] = \Doctrine\DBAL\ParameterType::INTEGER;
        }

        $sql = sprintf('
            SELECT COUNT(p.id)
            FROM players p
            LEFT JOIN clubs AS c ON c.id = p.club_id
            WHERE 1 = 1 %s',
            $filtersQuery
        );

        // @phpstan-ignore-next-line
        return (int) $this->entityManager->getConnection()->fetchOne($sql, $parameters, $types);
    }

    public function save(Player $player): void
    {
        $this->entityManager->persist($player);
        $this->entityManager->flush();

        $domainEvents = $player->pullDomainEvents();

        foreach ($domainEvents as $event) {
            $this->eventDispatcher->dispatch($event);
        }
    }

    public function delete(Player $player): void
    {
        $this->entityManager->remove($player);
        $this->entityManager->flush();

        $domainEvents = $player->pullDomainEvents();

        foreach ($domainEvents as $event) {
            $this->eventDispatcher->dispatch($event);
        }
    }
}
