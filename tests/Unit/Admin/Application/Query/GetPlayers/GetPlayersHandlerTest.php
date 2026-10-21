<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Application\Query\GetPlayers;

use Fantasy\Admin\Application\Query\GetPlayers\GetPlayersHandler;
use Fantasy\Admin\Application\Query\GetPlayers\GetPlayersQuery;
use Fantasy\Admin\Domain\Dto\PaginatedAdminPlayerDto;
use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class GetPlayersHandlerTest extends TestCase
{
    private AdminPlayerProviderInterface&MockObject $playerAdapterMock;
    private GetPlayersHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->playerAdapterMock = $this->createMock(AdminPlayerProviderInterface::class);
        $this->handler = new GetPlayersHandler($this->playerAdapterMock);
    }

    public function testItGetsPlayer(): void
    {
        // Arrange
        $query = new GetPlayersQuery(1, 10, []);

        // Assert
        $this->playerAdapterMock
            ->expects($this->once())
            ->method('getListForAdminPanel')
            ->with(1, 10)
            ->willReturn(new PaginatedAdminPlayerDto(
                [],
                100,
                1,
                10
            ));

        // Act
        ($this->handler)($query);
    }
}
