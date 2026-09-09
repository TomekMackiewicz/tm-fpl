<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerPriceOutOfRangeException;
use Fantasy\Players\Domain\Specification\PriceRangeSpecification;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Override;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class PriceRangeSpecificationTest extends TestCase
{
    private Player $validPlayer;
    private Player $underpricedPlayer;
    private Player $overpricedPlayer; 

    #[Override]
    protected function setUp(): void
    {
        $this->validPlayer = Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::FORWARD,
            Uuid::v7(),
            Price::fromFloat(14.5),
            AvailabilityStatus::custom('Injured', 25),
        );
        $this->underpricedPlayer = Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::FORWARD,
            Uuid::v7(),
            Price::fromFloat(2.5),
            AvailabilityStatus::custom('Injured', 25),
        );
        $this->overpricedPlayer = Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::FORWARD,
            Uuid::v7(),
            Price::fromFloat(16.5),
            AvailabilityStatus::custom('Injured', 25),
        );
    }

    public function testItIsSatisfiedWhenPlayerPriceWithinRange(): void
    {
        // Arrange
        $specification = new PriceRangeSpecification();

        // Act
        $result = $specification->isSatisfiedBy($this->validPlayer);

        // Assert
        $this->assertTrue($result);
    }

    public function testItIsNotSatisfiedWhenPriceToLow(): void
    {
        // Arrange
        $specification = new PriceRangeSpecification();

        // Assert
        $this->expectException(PlayerPriceOutOfRangeException::class);

        // Act
        $specification->isSatisfiedBy($this->underpricedPlayer);
    }

    public function testItIsNotSatisfiedWhenPriceToHigh(): void
    {
        // Arrange
        $specification = new PriceRangeSpecification();

        // Assert
        $this->expectException(PlayerPriceOutOfRangeException::class);

        // Act
        $specification->isSatisfiedBy($this->overpricedPlayer);
    }
}
