<?php

declare(strict_types=1);

namespace Fpl\Players\Infrastructure\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Fpl\Players\Domain\Aggregate\Player;
use Fpl\Players\Domain\Exception\PlayerNotFoundException;
use Fpl\Players\Domain\Repository\PlayerRepositoryInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;

final readonly class PlayerRepository implements PlayerRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private MessageBusInterface $eventBus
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
        
        // Wykonujemy flush(), aby upewnić się, że dane trafiły do bazy przed publikacją zdarzeń
        $this->entityManager->flush();

        // 2. CZYSZCZENIE I PUBLIKACJA ZDARZEŃ DOMENOWYCH
        // Wyciągamy nagromadzone eventy (np. PlayerRegistered, PlayerTransferred)
        $domainEvents = $player->pullDomainEvents();

        // Wysyłamy zdarzenia na szynę wiadomości Symfony Messenger
        foreach ($domainEvents as $event) {
            $this->eventBus->dispatch($event);
        }
    }
}
