<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Application\Command\UpdatePlayerPrice;

use Fantasy\Players\Application\Command\UpdatePlayerPrice\UpdatePlayerPriceCommand;
use Fantasy\Players\Application\Command\UpdatePlayerPrice\UpdatePlayerPriceHandler;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Exception\PlayerPriceOutOfRangeException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\Specification\PriceRangeSpecification;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class UpdatePlayerPriceHandlerTest extends TestCase
{
    private PlayerRepositoryInterface&MockObject $playerRepositoryMock;
    private Player&MockObject $playerMock;
    private UpdatePlayerPriceHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->playerRepositoryMock = $this->createMock(PlayerRepositoryInterface::class);
        $this->playerMock = $this->createMock(Player::class);

        $this->handler = new UpdatePlayerPriceHandler(
            $this->playerRepositoryMock,
            new PriceRangeSpecification()
        );
    }

    public function testItThrowsExceptionIfPlayerNotFound(): void
    {
        // Arrange
        $command = new UpdatePlayerPriceCommand(
            Uuid::v7(),
            6.5,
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
            ->method('validateUpdatePrice');

        // Act
        ($this->handler)($command);
    }

    public function testItThrowsExceptionIfInvalidPrice(): void
    {
        // Arrange
        $command = new UpdatePlayerPriceCommand(
            Uuid::v7(),
            16.5,
        );

        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->playerId)
            ->willReturn($this->playerMock);

        $this->playerMock
            ->expects($this->once())
            ->method('validateUpdatePrice')
            ->with(new PriceRangeSpecification())
            ->willThrowException(new PlayerPriceOutOfRangeException());

        // Assert
        $this->expectException(PlayerPriceOutOfRangeException::class);

        // Act
        ($this->handler)($command);
    }

    public function testItUpdatesPlayerPrice(): void
    {
        // Arrange
        $command = new UpdatePlayerPriceCommand(
            Uuid::v7(),
            16.5,
        );

        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->playerId)
            ->willReturn($this->playerMock);

        $this->playerMock
            ->expects($this->once())
            ->method('validateUpdatePrice')
            ->with(new PriceRangeSpecification());

        // Assert
        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('save');

        // Act
        ($this->handler)($command);
    }
}
