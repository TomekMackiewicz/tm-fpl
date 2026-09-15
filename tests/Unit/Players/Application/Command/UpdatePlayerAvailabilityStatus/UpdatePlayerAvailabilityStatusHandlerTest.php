<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Application\Command\UpdatePlayerAvailabilityStatus;

use Fantasy\Players\Application\Command\UpdatePlayerAvailabilityStatus\UpdatePlayerAvailabilityStatusCommand;
use Fantasy\Players\Application\Command\UpdatePlayerAvailabilityStatus\UpdatePlayerAvailabilityStatusHandler;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\ChanceOfPlayingOutOfAllowedPercentagesException;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\Specification\ChanceOfPlayingWithinAllowedPercentagesSpecification;
use Fantasy\Players\Domain\Specification\StatusTypeSpecification;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class UpdatePlayerAvailabilityStatusHandlerTest extends TestCase
{
    private PlayerRepositoryInterface&MockObject $playerRepositoryMock;
    private Player&MockObject $playerMock;
    private UpdatePlayerAvailabilityStatusHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->playerRepositoryMock = $this->createMock(PlayerRepositoryInterface::class);
        $this->playerMock = $this->createMock(Player::class);

        $this->handler = new UpdatePlayerAvailabilityStatusHandler(
            $this->playerRepositoryMock,
            new ChanceOfPlayingWithinAllowedPercentagesSpecification(),
            new StatusTypeSpecification(),
        );
    }

    public function testItThrowsExceptionIfPlayerNotFound(): void
    {
        // Arrange
        $command = new UpdatePlayerAvailabilityStatusCommand(
            Uuid::v7(),
            'Available',
            75,
        );

        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->playerId)
            ->willReturn(null);

        // Assert
        $this->expectException(PlayerNotFoundException::class);

        $this->playerMock
            ->expects($this->never())
            ->method('validatePlayerAvailabilityStatus');

        // Act
        ($this->handler)($command);
    }

    public function testItThrowsExceptionIfInvalidAvailabilityStatus(): void
    {
        // Arrange
        $command = new UpdatePlayerAvailabilityStatusCommand(
            Uuid::v7(),
            'Available',
            75,
        );

        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->playerId)
            ->willReturn($this->playerMock);

        $this->playerMock
            ->expects($this->once())
            ->method('validatePlayerAvailabilityStatus')
            ->with(
                new StatusTypeSpecification(),
                new ChanceOfPlayingWithinAllowedPercentagesSpecification()
            )
            ->willThrowException(new ChanceOfPlayingOutOfAllowedPercentagesException());

        // Assert
        $this->expectException(ChanceOfPlayingOutOfAllowedPercentagesException::class);

        // Act
        ($this->handler)($command);
    }

    public function testItUpdatesPlayerAvailabilityStatus(): void
    {
        // Arrange
        $command = new UpdatePlayerAvailabilityStatusCommand(
            Uuid::v7(),
            'Available',
            75,
        );

        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->playerId)
            ->willReturn($this->playerMock);

        $this->playerMock
            ->expects($this->once())
            ->method('validatePlayerAvailabilityStatus')
            ->with(
                new StatusTypeSpecification(),
                new ChanceOfPlayingWithinAllowedPercentagesSpecification()
            );

        // Assert
        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('save');

        // Act
        ($this->handler)($command);
    }
}
