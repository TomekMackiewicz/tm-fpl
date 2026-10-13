<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Application\Query\GetPlayer;

use Fantasy\Admin\Application\Query\GetPlayer\GetPlayerHandler;
use Fantasy\Admin\Application\Query\GetPlayer\GetPlayerQuery;
use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class GetPlayerHandlerTest extends TestCase
{
    private AdminPlayerProviderInterface&MockObject $playerAdapterMock;
    private GetPlayerHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->playerAdapterMock = $this->createMock(AdminPlayerProviderInterface::class);
        $this->handler = new GetPlayerHandler($this->playerAdapterMock);
    }

    public function testItGetsPlayer(): void
    {
        // Arrange
        $query = new GetPlayerQuery('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f');

        // Assert
        $this->playerAdapterMock
            ->expects($this->once())
            ->method('getPlayerForAdminPanel')
            ->with($query->id)
            ->willReturn(new AdminPlayerDto(
                '01a0cf8d-ce3c-71a8-bfe0-74e113fd113f',
                'Erling',
                'Haaland',
                'FWD',
                150,
                'Available',
                100,
            ));

        // Act
        ($this->handler)($query);
    }
}
