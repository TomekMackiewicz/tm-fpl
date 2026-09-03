<?php

declare(strict_types=1);

namespace Fantasy\Players\Infrastructure\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Symfony\Component\Messenger\MessageBusInterface;
// use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Uid\Uuid;

final readonly class PlayerRepository implements PlayerRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private MessageBusInterface $eventBus,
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

    public function save(Player $player): void
    {
        $this->entityManager->persist($player);

        $this->entityManager->flush();

        $domainEvents = $player->pullDomainEvents();

        foreach ($domainEvents as $event) {
            $this->eventBus->dispatch($event);
        }
    }
}
