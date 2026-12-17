<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Fixtures\Application\Query\GetClubList;

use Fantasy\Fixtures\Application\Dto\ClubListItemDto;
use Fantasy\Fixtures\Application\Dto\PaginatedClubListDto;
use Fantasy\Fixtures\Application\Query\GetClubList\GetClubListHandler;
use Fantasy\Fixtures\Application\Query\GetClubList\GetClubListQuery;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class GetClubListHandlerTest extends TestCase
{
    private ClubRepositoryInterface&MockObject $repositoryMock;
    private GetClubListHandler $handler;
    /**
     * @var array<array{
     *  id: string,
     *  full_name: string,
     *  short_name: string,
     * }> $clubs
     */
    private array $clubs;
    /** @var array<ClubListItemDto> */
    private array $clubsDTOs;

    #[\Override]
    protected function setUp(): void
    {
        $this->repositoryMock = $this->createMock(ClubRepositoryInterface::class);
        $this->handler = new GetClubListHandler($this->repositoryMock);
        $this->clubs = [
            [
                'id' => '01a067ff-9703-7262-ba72-468186a1541d',
                'full_name' => 'Arsenal',
                'short_name' => 'ARS',
            ],
            [
                'id' => '01a0687b-e583-7748-b026-43687ccc68b1',
                'full_name' => 'Chelsea',
                'short_name' => 'CHE',
            ],
        ];
        $this->clubsDTOs = [
            new ClubListItemDto(
                Uuid::fromString('01a067ff-9703-7262-ba72-468186a1541d'),
                'Arsenal',
                'ARS',
            ),
            new ClubListItemDto(
                Uuid::fromString('01a0687b-e583-7748-b026-43687ccc68b1'),
                'Chelsea',
                'CHE',
            ),
        ];
    }

    public function testItGetsClubsList(): void
    {
        // Arrange
        $query = new GetClubListQuery(1, 10);
        $this->repositoryMock
            ->expects($this->once())
            ->method('getListForAdminPanel')
            ->with(1, 10)
            ->willReturn($this->clubs);
        $this->repositoryMock
            ->expects($this->once())
            ->method('countForAdminPanel')
            ->willReturn(2);

        // Act
        $result = ($this->handler)($query);

        // Assert
        $this->assertEquals(
            $result,
            new PaginatedClubListDto(
                $this->clubsDTOs,
                2,
                1,
                10,
            )
        );
    }
}
