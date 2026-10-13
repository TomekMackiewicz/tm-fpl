<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Application\Command\EditPlayer;

use Fantasy\Admin\Application\Command\EditPlayer\EditPlayerCommand;
use Fantasy\Admin\Application\Command\EditPlayer\EditPlayerHandler;
use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class EditPlayerHandlerTest extends TestCase
{
    private AdminPlayerProviderInterface&MockObject $playerAdapterMock;
    private EditPlayerHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->playerAdapterMock = $this->createMock(AdminPlayerProviderInterface::class);
        $this->handler = new EditPlayerHandler($this->playerAdapterMock);
    }

    public function testItUpdatesPlayer(): void
    {
        // Arrange
        $command = new EditPlayerCommand(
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
            ->method('editPlayer')
            ->with($command->playerData);

        // Act
        ($this->handler)($command);
    }
}
