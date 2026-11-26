<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Application\Query\GetClubs;

use Fantasy\Admin\Application\Query\GetClubs\GetClubsHandler;
use Fantasy\Admin\Application\Query\GetClubs\GetClubsQuery;
use Fantasy\Admin\Domain\Dto\PaginatedAdminClubDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class GetClubsHandlerTest extends TestCase
{
    private AdminFixtureProviderInterface&MockObject $clubAdapterMock;
    private GetClubsHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->clubAdapterMock = $this->createMock(AdminFixtureProviderInterface::class);
        $this->handler = new GetClubsHandler($this->clubAdapterMock);
    }

    public function testItGetsClubs(): void
    {
        // Arrange
        $query = new GetClubsQuery(1, 10);

        // Assert
        $this->clubAdapterMock
            ->expects($this->once())
            ->method('getClubListForAdminPanel')
            ->with(1, 10)
            ->willReturn(new PaginatedAdminClubDto(
                [],
                100,
                1,
                10
            ));

        // Act
        ($this->handler)($query);
    }
}
