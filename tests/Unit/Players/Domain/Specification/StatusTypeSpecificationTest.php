<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\InvalidStatusTypeException;
use Fantasy\Players\Domain\Specification\StatusTypeSpecification;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class StatusTypeSpecificationTest extends TestCase
{
    private Player $validPlayer;
    private Player $invalidPlayer;

    #[\Override]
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
            AvailabilityStatus::custom('Injure', 25),
        );
    }

    public function testItIsSatisfiedWhenValidStatusType(): void
    {
        // Arrange
        $specification = new StatusTypeSpecification();

        // Act
        $result = $specification->isSatisfiedBy($this->validPlayer);

        // Assert
        $this->assertTrue($result);
    }

    public function testItIsNotSatisfiedWhenInvalidStatusType(): void
    {
        // Arrange
        $specification = new StatusTypeSpecification();

        // Assert
        $this->expectException(InvalidStatusTypeException::class);

        // Act
        $specification->isSatisfiedBy($this->invalidPlayer);
    }
}
