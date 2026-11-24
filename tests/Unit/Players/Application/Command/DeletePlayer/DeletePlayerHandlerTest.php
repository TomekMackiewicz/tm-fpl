<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Application\Command\DeletePlayer;

use Fantasy\Players\Application\Command\DeletePlayer\DeletePlayerCommand;
use Fantasy\Players\Application\Command\DeletePlayer\DeletePlayerHandler;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class DeletePlayerHandlerTest extends TestCase
{
    private PlayerRepositoryInterface&MockObject $playerRepositoryMock;
    private Player&MockObject $playerMock;
    private DeletePlayerHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->playerRepositoryMock = $this->createMock(PlayerRepositoryInterface::class);
        $this->playerMock = $this->createMock(Player::class);

        $this->handler = new DeletePlayerHandler(
            $this->playerRepositoryMock,
        );
    }

    public function testItThrowsExceptionIfPlayerNotFound(): void
    {
        // Arrange
        $command = new DeletePlayerCommand(
            Uuid::v7(),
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
            ->method('delete');

        // Act
        ($this->handler)($command);
    }

    public function testItDeletesPlayer(): void
    {
        // Arrange
        $command = new DeletePlayerCommand(
            Uuid::v7(),
        );

        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->playerId)
            ->willReturn($this->playerMock);

        $this->playerMock
            ->expects($this->once())
            ->method('delete');

        // Assert
        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('delete');

        // Act
        ($this->handler)($command);
    }
}
