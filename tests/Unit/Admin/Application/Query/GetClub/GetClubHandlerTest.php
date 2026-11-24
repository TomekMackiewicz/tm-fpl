<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Application\Query\GetClub;

use Fantasy\Admin\Application\Query\GetClub\GetClubHandler;
use Fantasy\Admin\Application\Query\GetClub\GetClubQuery;
use Fantasy\Admin\Domain\Dto\AdminClubDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class GetClubHandlerTest extends TestCase
{
    private AdminFixtureProviderInterface&MockObject $clubAdapterMock;
    private GetClubHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->clubAdapterMock = $this->createMock(AdminFixtureProviderInterface::class);
        $this->handler = new GetClubHandler($this->clubAdapterMock);
    }

    public function testItGetsClub(): void
    {
        // Arrange
        $query = new GetClubQuery('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f');

        // Assert
        $this->clubAdapterMock
            ->expects($this->once())
            ->method('getClubForAdminPanel')
            ->with($query->id)
            ->willReturn(new AdminClubDto(
                '01a0cf8d-ce3c-71a8-bfe0-74e113fd113f',
                'MUN',
            ));

        // Act
        ($this->handler)($query);
    }
}
