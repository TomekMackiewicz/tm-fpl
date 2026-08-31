<?php

declare(strict_types=1);

namespace Fpl\Players\Domain\Model;

use DomainException;
use Fpl\Players\Domain\ValueObject\Price;
use Fpl\Players\Domain\ValueObject\Position;
use Fpl\Players\Domain\Event\PlayerTransferred;
use Fpl\Players\Domain\Event\PlayerPriceChanged;
use Fpl\SharedKernel\Domain\Event\DomainEventInterface;
use Symfony\Component\Uid\Uuid;

class Player
{
    // Tablica przechowująca zdarzenia, które zaszły podczas cyklu życia obiektu
    /** @var array<DomainEventInterface> */
    private array $recordedEvents = [];

    private function __construct(
        private Uuid $id,
        private string $name,
        private Position $position,
        private string $clubId,
        private Price $price
    ) {
        $this->id = Uuid::v7();
    }

    // Factory method (Nazwany konstruktor)
    public static function register(
        Uuid $id,
        string $name,
        Position $position,
        string $clubId,
        Price $initialPrice
    ): self {
        if (empty(trim($name))) {
            throw new DomainException('Imię i nazwisko piłkarza nie mogą być puste.');
        }

        return new self($id, $name, $position, $clubId, $initialPrice);
    }

    // Biznesowa metoda zmiany klubu (Niezmiennik: nie można przejść do tego samego klubu)
    public function transferToClub(string $newClubId): void
    {
        if ($this->clubId === $newClubId) {
            throw new DomainException(
                sprintf('Piłkarz %s już reprezentuje klub %s.', $this->name, $newClubId)
            );
        }

        $oldClubId = $this->clubId;
        $this->clubId = $newClubId;

        // Rejestrujemy zdarzenie dla reszty systemu
        $this->record(new PlayerTransferred($this->id, $oldClubId, $newClubId));
    }

    // Biznesowa metoda zmiany ceny
    public function updatePrice(Price $newPrice): void
    {
        if ($this->price->equals($newPrice)) {
            return; // Brak zmiany, ignorujemy bez błędu
        }

        $oldPrice = $this->price;
        $this->price = $newPrice;

        $this->record(new PlayerPriceChanged($this->id, $oldPrice, $newPrice));
    }

    // Pobieranie i czyszczenie zdrazeń przed zapisem w bazie (przez Repozytorium)
    /**
     * @return array<DomainEventInterface>
     */
    public function pullDomainEvents(): array
    {
        $events = $this->recordedEvents;
        $this->recordedEvents = [];

        return $events;
    }

    private function record(DomainEventInterface $event): void
    {
        $this->recordedEvents[] = $event;
    }

    // Gettery tylko do celów mapowania ORM / odczytu
    public function getId(): Uuid { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getPosition(): Position { return $this->position; }
    public function getClubId(): string { return $this->clubId; }
    public function getPrice(): Price { return $this->price; }
}
