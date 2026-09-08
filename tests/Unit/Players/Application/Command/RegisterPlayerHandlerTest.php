<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Application\Command\RegisterPlayer;

use Fantasy\Players\Application\Command\RegisterPlayer\RegisterPlayerCommand;
use Fantasy\Players\Application\Command\RegisterPlayer\RegisterPlayerHandler;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\Specification\RegisterPlayerSpecificationChainInterface;
use Override;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class RegisterPlayerHandlerTest extends TestCase
{
    private PlayerRepositoryInterface&MockObject $playerRepositoryMock;
    private RegisterPlayerSpecificationChainInterface&MockObject $specificationChainMock;
    private RegisterPlayerHandler $handler;

    #[Override]
    protected function setUp(): void
    {
        $this->playerRepositoryMock = $this->createMock(PlayerRepositoryInterface::class);
        $this->specificationChainMock = $this->createMock(RegisterPlayerSpecificationChainInterface::class);

        $this->handler = new RegisterPlayerHandler(
            $this->playerRepositoryMock,
            $this->specificationChainMock
        );
    }

    public function testShouldSuccessfullyRegisterPlayerAndSaveToRepository(): void
    {
        // Arrange
        $command = new RegisterPlayerCommand(
            firstName: 'Erling',
            lastName: 'Haaland',
            displayName: 'Haaland',
            positionCode: 'FWD',
            initialPrice: 14.0,
            clubId: Uuid::v7(),
            availabilityStatus: 'Available',
            chanceOfPlaying: 100
        );

        // Assert
        $this->specificationChainMock
            ->expects($this->once())
            ->method('isSatisfiedBy');

        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Player::class));

        // Act
        ($this->handler)($command);
    }

    public function testShouldPropagateExceptionWhenSpecificationChainFails(): void
    {
        // Arrange
        $command = new RegisterPlayerCommand(
            firstName: 'Erling',
            lastName: 'Haaland',
            displayName: 'Haaland',
            positionCode: 'FWD',
            initialPrice: 14.0,
            clubId: Uuid::v7(),
            availabilityStatus: 'Available',
            chanceOfPlaying: 100
        );

        $this->specificationChainMock
            ->expects($this->once())
            ->method('isSatisfiedBy')
            ->willThrowException(new \DomainException('Player name cannot be empty.'));

        // Assert
        $this->expectException(\DomainException::class);

        $this->playerRepositoryMock
            ->expects($this->never())
            ->method('save')
            ->with($this->isInstanceOf(Player::class)); 

        // Act
        ($this->handler)($command);
    }
}
