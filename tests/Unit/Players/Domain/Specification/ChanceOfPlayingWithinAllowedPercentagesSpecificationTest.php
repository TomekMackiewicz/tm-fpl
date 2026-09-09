<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\ChanceOfPlayingOutOfAllowedPercentagesException;
use Fantasy\Players\Domain\Specification\ChanceOfPlayingWithinAllowedPercentagesSpecification;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Override;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ChanceOfPlayingWithinAllowedPercentagesSpecificationTest extends TestCase
{
    private Player $validPlayer;
    private Player $invalidPlayer; 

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
        $this->invalidPlayer = Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::FORWARD,
            Uuid::v7(),
            Price::fromFloat(14.5),
            AvailabilityStatus::custom('Injured', 24),
        );
    }

    public function testItIsSatisfiedWhenChanceOfPlayingWithinAllowedPercentages(): void
    {
        // Arrange
        $specification = new ChanceOfPlayingWithinAllowedPercentagesSpecification();

        // Act
        $result = $specification->isSatisfiedBy($this->validPlayer);

        // Assert
        $this->assertTrue($result);
    }

    public function testItIsNotSatisfiedWhenChanceOfPlayingNotWithinAllowedPercentages(): void
    {
        // Arrange
        $specification = new ChanceOfPlayingWithinAllowedPercentagesSpecification();

        // Assert
        $this->expectException(ChanceOfPlayingOutOfAllowedPercentagesException::class);

        // Act
        $specification->isSatisfiedBy($this->invalidPlayer);
    }
}
