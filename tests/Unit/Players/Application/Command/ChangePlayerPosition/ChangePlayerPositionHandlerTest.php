<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Application\Command\UpdatePlayerPrice;

use Fantasy\Players\Application\Command\ChangePlayerPosition\ChangePlayerPositionCommand;
use Fantasy\Players\Application\Command\ChangePlayerPosition\ChangePlayerPositionHandler;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\InvalidPlayerPositionException;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ChangePlayerPositionHandlerTest extends TestCase
{
    private PlayerRepositoryInterface&MockObject $playerRepositoryMock;
    private Player&MockObject $playerMock;
    private ChangePlayerPositionHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->playerRepositoryMock = $this->createMock(PlayerRepositoryInterface::class);
        $this->playerMock = $this->createMock(Player::class);

        $this->handler = new ChangePlayerPositionHandler(
            $this->playerRepositoryMock,
        );
    }

    public function testItThrowsExceptionIfPlayerNotFound(): void
    {
        // Arrange
        $command = new ChangePlayerPositionCommand(
            Uuid::v7(),
            'FWD',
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
            ->method('changePosition');

        // Act
        ($this->handler)($command);
    }

    public function testItThrowsExceptionIfInvalidPosition(): void
    {
        // Arrange
        $command = new ChangePlayerPositionCommand(
            Uuid::v7(),
            'INV',
        );

        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->playerId)
            ->willReturn($this->playerMock);

        // Assert
        $this->playerMock
            ->expects($this->never())
            ->method('changePosition');

        $this->expectException(InvalidPlayerPositionException::class);

        // Act
        ($this->handler)($command);
    }

    public function testItChangesPlayerPosition(): void
    {
        // Arrange
        $command = new ChangePlayerPositionCommand(
            Uuid::v7(),
            'MID',
        );

        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->playerId)
            ->willReturn($this->playerMock);

        $this->playerMock
            ->expects($this->once())
            ->method('changePosition');

        // Assert
        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('save');

        // Act
        ($this->handler)($command);
    }
}
