<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Aggregate;

use Fantasy\Players\Domain\Exception\ChanceOfPlayingOutOfAllowedPercentagesException;
use Fantasy\Players\Domain\Exception\InvalidStatusTypeException;
use Fantasy\Players\Domain\Exception\PlayerPriceOutOfRangeException;
use Fantasy\Players\Domain\Exception\PlayerRegistrationException;
use Fantasy\Players\Domain\Exception\PlayerUpdateException;
use Fantasy\Players\Domain\Specification\ChanceOfPlayingWithinAllowedPercentagesSpecification;
use Fantasy\Players\Domain\Specification\EditPlayerSpecificationChainInterface;
use Fantasy\Players\Domain\Specification\PriceRangeSpecification;
use Fantasy\Players\Domain\Specification\RegisterPlayerSpecificationChainInterface;
use Fantasy\Players\Domain\Specification\StatusTypeSpecification;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use Fantasy\SharedKernel\Domain\Event\DomainEventInterface;
use Symfony\Component\Uid\Uuid;

class Player
{
    private readonly Uuid $id;

    /** @var array<DomainEventInterface> */
    private array $recordedEvents = [];

    private function __construct(
        private PlayerName $name,
        private Position $position,
        private Price $price,
        private AvailabilityStatus $availabilityStatus,
        private ?Uuid $clubId = null,
    ) {
        $this->id = Uuid::v7();
    }

    public static function register(
        PlayerName $name,
        Position $position,
        Price $initialPrice,
        AvailabilityStatus $availabilityStatus,
        ?Uuid $clubId = null,
    ): self {
        // TODO - event?

        return new self($name, $position, $initialPrice, $availabilityStatus, $clubId);
    }

    public function edit(
        PlayerName $name,
        Position $position,
        Price $price,
        AvailabilityStatus $availabilityStatus,
        ?Uuid $clubId = null,
    ): void {
        $this->name = $name;
        $this->position = $position;
        $this->price = $price;
        $this->availabilityStatus = $availabilityStatus;
        $this->clubId = $clubId;

        // TODO - event?
    }

    public function validateRegistration(RegisterPlayerSpecificationChainInterface $specificationChain): void
    {
        try {
            $specificationChain->isSatisfiedBy($this);
        } catch (\Exception $e) {
            throw new PlayerRegistrationException(sprintf('player.register.error. Reason: %s', $e->getMessage()), $e->getCode(), $e);
        }
    }

    public function validateUpdate(EditPlayerSpecificationChainInterface $specificationChain): void
    {
        try {
            $specificationChain->isSatisfiedBy($this);
        } catch (\Exception $e) {
            throw new PlayerUpdateException(sprintf('player.update.error. Reason: %s', $e->getMessage()), $e->getCode(), $e);
        }
    }

    public function transferToClub(Uuid $newClubId): void
    {
        if ($this->clubId?->toString() === $newClubId->toString()) {
            throw new \DomainException(sprintf('Player %s already in club %s.', $this->name->toFull(), $newClubId));
        }

        // $oldClubId = $this->clubId;
        $this->clubId = $newClubId;

        // $this->record(new PlayerTransferred($this->id, $oldClubId, $newClubId));
    }

    public function updatePrice(Price $newPrice): void
    {
        if ($this->price->equals($newPrice)) {
            return;
        }

        // $oldPrice = $this->price;
        $this->price = $newPrice;

        // $this->record(new PlayerPriceChanged($this->id, $oldPrice, $newPrice));
    }

    public function validateUpdatePrice(PriceRangeSpecification $specification): void
    {
        try {
            $specification->isSatisfiedBy($this);
        } catch (\Exception $e) {
            throw new PlayerPriceOutOfRangeException(sprintf('player.update_price.error. Reason: %s', $e->getMessage()), $e->getCode(), $e);
        }
    }

    public function changePosition(Position $newPosition): void
    {
        if ($this->position === $newPosition) {
            return;
        }

        $this->position = $newPosition;

        // $this->record(new PlayerPositionChanged($this->id, $oldPrice, $newPrice));
    }

    public function updatePlayerAvailabilityStatus(AvailabilityStatus $newStatus): void
    {
        $this->availabilityStatus = $newStatus;

        // $this->record(new PlayerAvailabilityChanged(
        //     $this->id,
        //     $newStatus->type(),
        //     $newStatus->chance()
        // ));
    }

    public function delete(Uuid $id): void
    {
        // TODO - events? Business rules?
    }

    public function validatePlayerAvailabilityStatus(
        StatusTypeSpecification $statusTypeSpecification,
        ChanceOfPlayingWithinAllowedPercentagesSpecification $chanceOfPlayingSpecification,
    ): void {
        try {
            $statusTypeSpecification->isSatisfiedBy($this);
            $chanceOfPlayingSpecification->isSatisfiedBy($this);
        } catch (InvalidStatusTypeException $e) {
            throw new InvalidStatusTypeException(sprintf('player.update_availability_status.error. Reason: %s', $e->getMessage()), $e->getCode(), $e);
        } catch (\Exception $e) {
            throw new ChanceOfPlayingOutOfAllowedPercentagesException(sprintf('player.update_availability_status.error. Reason: %s', $e->getMessage()), $e->getCode(), $e);
        }
    }

    /**
     * @return array<DomainEventInterface>
     */
    public function pullDomainEvents(): array
    {
        $events = $this->recordedEvents;
        $this->recordedEvents = [];

        return $events;
    }

    // private function record(DomainEventInterface $event): void
    // {
    //     $this->recordedEvents[] = $event;
    // }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getName(): PlayerName
    {
        return $this->name;
    }

    public function getPosition(): Position
    {
        return $this->position;
    }

    public function getClubId(): ?Uuid
    {
        return $this->clubId;
    }

    public function getPrice(): Price
    {
        return $this->price;
    }

    public function getAvailabilityStatus(): AvailabilityStatus
    {
        return $this->availabilityStatus;
    }
}
