<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Application\Command\EditClub;

use Fantasy\Admin\Application\Command\EditClub\EditClubCommand;
use Fantasy\Admin\Application\Command\EditClub\EditClubHandler;
use Fantasy\Admin\Domain\Dto\AdminClubDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class EditClubHandlerTest extends TestCase
{
    private AdminFixtureProviderInterface&MockObject $clubAdapterMock;
    private EditClubHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->clubAdapterMock = $this->createMock(AdminFixtureProviderInterface::class);
        $this->handler = new EditClubHandler($this->clubAdapterMock);
    }

    public function testItUpdatesClub(): void
    {
        // Arrange
        $command = new EditClubCommand(
            new AdminClubDto(
                '01a0cf8d-ce3c-71a8-bfe0-74e113fd113f',
                'MUN',
            )
        );

        // Assert
        $this->clubAdapterMock
            ->expects($this->once())
            ->method('editClub')
            ->with($command->clubData);

        // Act
        ($this->handler)($command);
    }
}
