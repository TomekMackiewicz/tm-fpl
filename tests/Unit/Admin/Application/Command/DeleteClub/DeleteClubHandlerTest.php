<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Application\Command\DeleteClub;

use Fantasy\Admin\Application\Command\DeleteClub\DeleteClubCommand;
use Fantasy\Admin\Application\Command\DeleteClub\DeleteClubHandler;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class DeleteClubHandlerTest extends TestCase
{
    private AdminFixtureProviderInterface&MockObject $clubAdapterMock;
    private DeleteClubHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->clubAdapterMock = $this->createMock(AdminFixtureProviderInterface::class);
        $this->handler = new DeleteClubHandler($this->clubAdapterMock);
    }

    public function testItDeletesClub(): void
    {
        // Arrange
        $command = new DeleteClubCommand('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f');

        // Assert
        $this->clubAdapterMock
            ->expects($this->once())
            ->method('deleteClub')
            ->with($command->id);

        // Act
        ($this->handler)($command);
    }
}
