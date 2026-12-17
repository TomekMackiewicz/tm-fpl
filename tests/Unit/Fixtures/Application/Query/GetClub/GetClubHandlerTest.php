<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Fixtures\Application\Query\GetClub;

use Fantasy\Fixtures\Application\Dto\ClubDto;
use Fantasy\Fixtures\Application\Query\GetClub\GetClubHandler;
use Fantasy\Fixtures\Application\Query\GetClub\GetClubQuery;
use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class GetClubHandlerTest extends TestCase
{
    private ClubRepositoryInterface&MockObject $repository;
    private GetClubHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->repository = $this->createMock(ClubRepositoryInterface::class);
        $this->handler = new GetClubHandler($this->repository);
    }

    public function testItThrowsExceptionIfClubNotFound(): void
    {
        // Arrange
        $query = new GetClubQuery(Uuid::fromString('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f'));

        // Assert
        $this->repository
            ->expects($this->once())
            ->method('get')
            ->with($query->id)
            ->willReturn(null);

        $this->expectException(ClubNotFoundException::class);

        // Act
        ($this->handler)($query);
    }

    public function testItGetsClub(): void
    {
        // Arrange
        $query = new GetClubQuery(Uuid::fromString('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f'));
        $club = Club::register(
            'Manchester United',
            'MUN'
        );

        // Assert
        $this->repository
            ->expects($this->once())
            ->method('get')
            ->with($query->id)
            ->willReturn($club);

        // Act
        $result = ($this->handler)($query);

        // Assert
        $this->assertEquals(
            new ClubDto(
                $club->getId(),
                'Manchester United',
                'MUN'
            ),
            $result,
        );
    }
}
