<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Application\Command\DeletePlayer;

use Fantasy\Admin\Application\Command\DeletePlayer\DeletePlayerCommand;
use Fantasy\Admin\Application\Command\DeletePlayer\DeletePlayerHandler;
use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class DeletePlayerHandlerTest extends TestCase
{
    private AdminPlayerProviderInterface&MockObject $playerAdapterMock;
    private DeletePlayerHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->playerAdapterMock = $this->createMock(AdminPlayerProviderInterface::class);
        $this->handler = new DeletePlayerHandler($this->playerAdapterMock);
    }

    public function testItDeletesPlayer(): void
    {
        // Arrange
        $command = new DeletePlayerCommand('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f');

        // Assert
        $this->playerAdapterMock
            ->expects($this->once())
            ->method('deletePlayer')
            ->with($command->id);

        // Act
        ($this->handler)($command);
    }
}
