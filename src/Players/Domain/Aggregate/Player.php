<?php

declare(strict_types=1);

namespace Fpl\Players\Domain\Aggregate;

use Fpl\Players\Domain\Event\PlayerAvailabilityChanged;
use Fpl\Players\Domain\Event\PlayerPriceChanged;
use Fpl\Players\Domain\Event\PlayerTransferred;
use Fpl\Players\Domain\ValueObject\AvailabilityStatus;
use Fpl\Players\Domain\ValueObject\PlayerName;
use Fpl\Players\Domain\ValueObject\Position;
use Fpl\Players\Domain\ValueObject\Price;
use Fpl\SharedKernel\Domain\Event\DomainEventInterface;
use Symfony\Component\Uid\Uuid;

class Player
{
    private readonly Uuid $id;

    // Tablica przechowująca zdarzenia, które zaszły podczas cyklu życia obiektu
    /** @var array<DomainEventInterface> */
    private array $recordedEvents = [];

    private function __construct(
        // private Uuid $id,
        private readonly PlayerName $name,
        private readonly Position $position,
        private Uuid $clubId,
        private Price $price,
        private AvailabilityStatus $availabilityStatus,
    ) {
        $this->id = Uuid::v7();
    }

    // Factory method (Nazwany konstruktor)
    public static function register(
        // Uuid $id,
        PlayerName $name,
        Position $position,
        Uuid $clubId,
        Price $initialPrice,
        AvailabilityStatus $availabilityStatus,
    ): self {
        // Validation in VO
        // if (empty(trim($name->toFull()))) {
        //     throw new DomainException('Imię i nazwisko piłkarza nie mogą być puste.');
        // }

        return new self($name, $position, $clubId, $initialPrice, $availabilityStatus);
    }

    // Biznesowa metoda zmiany klubu (Niezmiennik: nie można przejść do tego samego klubu)
    public function transferToClub(Uuid $newClubId): void
    {
        if ($this->clubId === $newClubId) {
            throw new \DomainException(sprintf('Piłkarz %s już reprezentuje klub %s.', $this->name->toFull(), $newClubId));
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
            return;
        }

        $oldPrice = $this->price;
        $this->price = $newPrice;

        $this->record(new PlayerPriceChanged($this->id, $oldPrice, $newPrice));
    }

    public function reportInjuryOrSuspension(AvailabilityStatus $newStatus): void
    {
        $this->availabilityStatus = $newStatus;

        // Publikujemy zdarzenie domenowe – kluczowe dla modułu Zarządzania Składem!
        $this->record(new PlayerAvailabilityChanged(
            $this->id,
            $newStatus->type(), 
            $newStatus->chance()
        ));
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
    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name->toFull();
    }

    public function getPosition(): Position
    {
        return $this->position;
    }

    public function getClubId(): Uuid
    {
        return $this->clubId;
    }

    public function getPrice(): Price
    {
        return $this->price;
    }
}
