<?php

declare(strict_types=1);

namespace Fantasy\Players\Infrastructure\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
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
     * @return array<int, array{
     *  id: string,
     *  first_name: string,
     *  last_name: string,
     *  position: string,
     *  price_in_tenths: int,
     *  availability_status: string,
     *  chance_of_playing: int
     * }>
     */
    public function getListForAdminPanel(int $page, int $limit): array
    {
        $offset = ($page - 1) * $limit;

        // @phpstan-ignore-next-line
        return $this->entityManager->getConnection()->fetchAllAssociative(
            'SELECT
                id,
                first_name,
                last_name,
                position,
                price_in_tenths,
                availability_status,
                chance_of_playing
            FROM players
            LIMIT :limit OFFSET :offset',
            [
                'limit' => $limit,
                'offset' => $offset,
            ],
            [
                'limit' => \Doctrine\DBAL\ParameterType::INTEGER,
                'offset' => \Doctrine\DBAL\ParameterType::INTEGER,
            ]
        );
    }

    public function countForAdminPanel(): int
    {
        $sql = 'SELECT COUNT(id) FROM players';
        $stmt = $this->entityManager->getConnection()->prepare($sql);

        // @phpstan-ignore-next-line
        return (int) $stmt->executeQuery()->fetchOne();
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
