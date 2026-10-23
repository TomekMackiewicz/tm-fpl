<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Application\Command\CreatePlayer;

use Fantasy\Admin\Application\Command\CreatePlayer\CreatePlayerCommand;
use Fantasy\Admin\Application\Command\CreatePlayer\CreatePlayerHandler;
use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CreatePlayerHandlerTest extends TestCase
{
    private AdminPlayerProviderInterface&MockObject $playerAdapterMock;
    private CreatePlayerHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->playerAdapterMock = $this->createMock(AdminPlayerProviderInterface::class);
        $this->handler = new CreatePlayerHandler($this->playerAdapterMock);
    }

    public function testItCreatesPlayer(): void
    {
        // Arrange
        $command = new CreatePlayerCommand(
            new AdminPlayerDto(
                '01a0cf8d-ce3c-71a8-bfe0-74e113fd113f',
                'Erling',
                'Haaland',
                'FWD',
                150,
                'Available',
                100,
            )
        );

        // Assert
        $this->playerAdapterMock
            ->expects($this->once())
            ->method('createPlayer')
            ->with($command->playerData);

        // Act
        ($this->handler)($command);
    }
}
