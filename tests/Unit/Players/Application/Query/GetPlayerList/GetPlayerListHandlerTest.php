<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Application\Query\GetPlayerList;

use Fantasy\Players\Application\Dto\PaginatedPlayerListDto;
use Fantasy\Players\Application\Dto\PlayerListItemDto;
use Fantasy\Players\Application\Query\GetPlayerList\GetPlayerListHandler;
use Fantasy\Players\Application\Query\GetPlayerList\GetPlayerListQuery;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class GetPlayerListHandlerTest extends TestCase
{
    private PlayerRepositoryInterface&MockObject $repositoryMock;
    private GetPlayerListHandler $handler;
    /**
     * @var array<array{
     *  id: string,
     *  first_name: string,
     *  last_name: string,
     *  position: string,
     *  price_in_tenths: int,
     *  availability_status: string,
     *  chance_of_playing: int,
     *  full_name: ?string,
     * }> $players
     */
    private array $players;
    /** @var array<PlayerListItemDto> */
    private array $playersDTOs;

    #[\Override]
    protected function setUp(): void
    {
        $this->repositoryMock = $this->createMock(PlayerRepositoryInterface::class);
        $this->handler = new GetPlayerListHandler($this->repositoryMock);
        $this->players = [
            [
                'id' => '01a067ff-9703-7262-ba72-468186a1541d',
                'first_name' => 'Erling',
                'last_name' => 'Haaland',
                'position' => 'FWD',
                'price_in_tenths' => 150,
                'availability_status' => 'Available',
                'chance_of_playing' => 100,
                'full_name' => 'Manchester City',
            ],
            [
                'id' => '01a0687b-e583-7748-b026-43687ccc68b1',
                'first_name' => 'Cole',
                'last_name' => 'Palmer',
                'position' => 'MID',
                'price_in_tenths' => 100,
                'availability_status' => 'Available',
                'chance_of_playing' => 100,
                'full_name' => 'Chelsea',
            ],
        ];
        $this->playersDTOs = [
            new PlayerListItemDto(
                '01a067ff-9703-7262-ba72-468186a1541d',
                'Erling',
                'Haaland',
                'FWD',
                150,
                'Available',
                100,
                'Manchester City',
            ),
            new PlayerListItemDto(
                '01a0687b-e583-7748-b026-43687ccc68b1',
                'Cole',
                'Palmer',
                'MID',
                100,
                'Available',
                100,
                'Chelsea',
            ),
        ];
    }

    public function testItGetsPlayersList(): void
    {
        // Arrange
        $query = new GetPlayerListQuery(1, 10, []);
        $this->repositoryMock
            ->expects($this->once())
            ->method('getListForAdminPanel')
            ->with(1, 10, [])
            ->willReturn($this->players);
        $this->repositoryMock
            ->expects($this->once())
            ->method('countForAdminPanel')
            ->with([])
            ->willReturn(2);

        // Act
        $result = ($this->handler)($query);

        // Assert
        $this->assertEquals(
            $result,
            new PaginatedPlayerListDto(
                $this->playersDTOs,
                2,
                1,
                10,
            )
        );
    }
}
