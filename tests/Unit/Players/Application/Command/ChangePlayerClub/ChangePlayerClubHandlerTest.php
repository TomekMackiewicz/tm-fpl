<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Application\Command\ChangePlayerClub;

use Fantasy\Players\Application\Command\ChangePlayerClub\ChangePlayerClubCommand;
use Fantasy\Players\Application\Command\ChangePlayerClub\ChangePlayerClubHandler;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ChangePlayerClubHandlerTest extends TestCase
{
    private PlayerRepositoryInterface&MockObject $playerRepositoryMock;
    private Player&MockObject $playerMock;
    private ChangePlayerClubHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->playerRepositoryMock = $this->createMock(PlayerRepositoryInterface::class);
        $this->playerMock = $this->createMock(Player::class);

        $this->handler = new ChangePlayerClubHandler(
            $this->playerRepositoryMock,
        );
    }

    public function testItThrowsExceptionIfPlayerNotFound(): void
    {
        // Arrange
        $command = new ChangePlayerClubCommand(
            Uuid::v7(),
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
            ->method('transferToClub');

        // Act
        ($this->handler)($command);
    }

    public function testItChangesPlayerClub(): void
    {
        // Arrange
        $command = new ChangePlayerClubCommand(
            Uuid::v7(),
            Uuid::v7(),
        );

        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->playerId)
            ->willReturn($this->playerMock);

        $this->playerMock
            ->expects($this->once())
            ->method('transferToClub');

        // Assert
        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('save');

        // Act
        ($this->handler)($command);
    }
}
