<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Domain\Specification;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Specification\RegisterPlayerSpecificationChain;
use Fantasy\Players\Domain\Specification\RegisterPlayerSpecificationInterface;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Override;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class RegisterPlayerSpecificationChainTest extends TestCase
{
    private RegisterPlayerSpecificationInterface&MockObject $specificationMock1;
    private RegisterPlayerSpecificationInterface&MockObject $specificationMock2;
    private Player $player;
    private RegisterPlayerSpecificationChain $registerPlayerSpecificationChain;

    #[Override]
    protected function setUp(): void
    {
        $this->specificationMock1 = $this->createMock(RegisterPlayerSpecificationInterface::class);
        $this->specificationMock2 = $this->createMock(RegisterPlayerSpecificationInterface::class);
        $this->player = Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::FORWARD,
            Uuid::v7(),
            Price::fromFloat(14.5),
            AvailabilityStatus::available(),
        );

        $this->registerPlayerSpecificationChain = new RegisterPlayerSpecificationChain(
            [$this->specificationMock1, $this->specificationMock2]
        );
    }

    public function testItReturnsTrueIfSpecificationsSatisfied(): void
    {
        // Arrange
        $this->specificationMock1
            ->expects($this->once())
            ->method('isSatisfiedBy')
            ->willReturn(true);
        $this->specificationMock2
            ->expects($this->once())
            ->method('isSatisfiedBy')
            ->willReturn(true);

        // Act
        $result = $this->registerPlayerSpecificationChain->isSatisfiedBy($this->player);

        // Assert
        $this->assertTrue($result);
    }

    public function testItThrowsExceptionIfSpecificationsNotSatisfied(): void
    {
        // Arrange
        $this->specificationMock1
            ->expects($this->once())
            ->method('isSatisfiedBy')
            ->willReturn(true);
        $this->specificationMock2
            ->expects($this->once())
            ->method('isSatisfiedBy')
            ->willThrowException(new \DomainException('Player name cannot be empty.'));

        // Assert
        $this->expectException(\DomainException::class);

        // Act
        $result = $this->registerPlayerSpecificationChain->isSatisfiedBy($this->player);
    }
}
