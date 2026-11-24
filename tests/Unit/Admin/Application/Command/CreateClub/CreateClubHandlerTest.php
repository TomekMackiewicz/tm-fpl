<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Application\Command\CreateClub;

use Fantasy\Admin\Application\Command\CreateClub\CreateClubCommand;
use Fantasy\Admin\Application\Command\CreateClub\CreateClubHandler;
use Fantasy\Admin\Domain\Dto\AdminClubDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class CreateClubHandlerTest extends TestCase
{
    private AdminFixtureProviderInterface&MockObject $clubAdapterMock;
    private CreateClubHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->clubAdapterMock = $this->createMock(AdminFixtureProviderInterface::class);
        $this->handler = new CreateClubHandler($this->clubAdapterMock);
    }

    public function testItCreatesClub(): void
    {
        // Arrange
        $command = new CreateClubCommand(
            new AdminClubDto(
                'Manchester United',
                'MUN',
            )
        );

        // Assert
        $this->clubAdapterMock
            ->expects($this->once())
            ->method('createClub')
            ->with($command->clubData);

        // Act
        ($this->handler)($command);
    }
}
