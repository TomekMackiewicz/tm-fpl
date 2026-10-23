<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Admin\Infrastructure\Adapter;

use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Domain\Dto\PaginatedAdminPlayerDto;
use Fantasy\Admin\Infrastructure\Adapter\PlayersModuleAdapter;
use Fantasy\Players\Application\Command\DeletePlayer\DeletePlayerCommand;
use Fantasy\Players\Application\Command\EditPlayer\EditPlayerCommand;
use Fantasy\Players\Application\Command\RegisterPlayer\RegisterPlayerCommand;
use Fantasy\Players\Application\Dto\PaginatedPlayerListDto;
use Fantasy\Players\Application\Dto\PlayerDto;
use Fantasy\Players\Application\Dto\PlayerListItemDto;
use Fantasy\Players\Application\Query\GetPlayer\GetPlayerHandler;
use Fantasy\Players\Application\Query\GetPlayer\GetPlayerQuery;
use Fantasy\Players\Application\Query\GetPlayerList\GetPlayerListHandler;
use Fantasy\Players\Application\Query\GetPlayerList\GetPlayerListQuery;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;
use Symfony\Component\Uid\Uuid;

final class PlayersModuleAdapterTest extends TestCase
{
    public function testItGetsPlayerForAdminPanel(): void
    {
        // Arrange
        $playerId = '123e4567-e89b-12d3-a456-426614174000';
        $clubId = Uuid::v7();
        $playerDto = new PlayerDto(
            $playerId,
            'Erling',
            'Haaland',
            'FWD',
            150,
            'Available',
            100,
            $clubId,
        );
        $messageBusMock = $this->createMock(MessageBusInterface::class);
        $envelope = new Envelope(new GetPlayerQuery($playerId), [
            new HandledStamp($playerDto, GetPlayerHandler::class),
        ]);
        $messageBusMock->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(fn (GetPlayerQuery $query): bool => $query->id === $playerId))
            ->willReturn($envelope);
        $adapter = new PlayersModuleAdapter(
            $this->createStub(MessageBusInterface::class),
            $messageBusMock,
        );

        // Act
        $result = $adapter->getPlayerForAdminPanel($playerId);

        // Assert
        $this->assertInstanceOf(AdminPlayerDto::class, $result);
        $this->assertSame($playerId, $result->id);
        $this->assertSame($playerDto->firstName, $result->firstName);
        $this->assertSame($playerDto->lastName, $result->lastName);
        $this->assertSame($playerDto->position, $result->position);
        $this->assertSame($playerDto->priceInTenths, $result->priceInTenths);
        $this->assertSame($playerDto->availabilityStatus, $result->availabilityStatus);
        $this->assertSame($playerDto->chanceOfPlaying, $result->chanceOfPlaying);
        $this->assertSame($playerDto->clubId?->toString(), $result->clubId);
    }

    public function testItGetsListForAdminPanel(): void
    {
        // Arrange
        $playerId = '123e4567-e89b-12d3-a456-426614174000';
        $playerListItemDto = new PlayerListItemDto(
            $playerId,
            'Erling',
            'Haaland',
            'FWD',
            150,
            'Available',
            100,
            '01a067ff-96bd-700e-a744-413e54072458',
        );
        $paginatedPlayerListDto = new PaginatedPlayerListDto(
            [$playerListItemDto],
            100,
            1,
            10,
        );
        $messageBusMock = $this->createMock(MessageBusInterface::class);
        $inputPage = -5;
        $expectedPage = 1;
        $limit = 10;
        $filters = ['position' => 'FWD'];
        $envelope = new Envelope(new GetPlayerListQuery($expectedPage, $limit, $filters), [
            new HandledStamp($paginatedPlayerListDto, GetPlayerListHandler::class),
        ]);
        $messageBusMock->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(fn (GetPlayerListQuery $query): bool => $query->page === $expectedPage
                && $query->limit === $limit
                && $query->filters === $filters))
            ->willReturn($envelope);
        $adapter = new PlayersModuleAdapter(
            $this->createStub(MessageBusInterface::class),
            $messageBusMock,
        );

        // Act
        $result = $adapter->getListForAdminPanel($inputPage, $limit, $filters);
        /** @var AdminPlayerDto $mappedPlayer */
        $mappedPlayer = $result->players[0];

        // Assert
        $this->assertInstanceOf(PaginatedAdminPlayerDto::class, $result);
        $this->assertSame(100, $result->totalItems);
        $this->assertSame(1, $result->currentPage);
        $this->assertSame(10, $result->limit);
        $this->assertCount(1, $result->players);
        $this->assertInstanceOf(AdminPlayerDto::class, $mappedPlayer);
        $this->assertSame($playerListItemDto->id, $mappedPlayer->id);
        $this->assertSame($playerListItemDto->firstName, $mappedPlayer->firstName);
        $this->assertSame($playerListItemDto->lastName, $mappedPlayer->lastName);
        $this->assertSame($playerListItemDto->position, $mappedPlayer->position);
        $this->assertSame($playerListItemDto->priceInTenths, $mappedPlayer->priceInTenths);
        $this->assertSame($playerListItemDto->availabilityStatus, $mappedPlayer->availabilityStatus);
        $this->assertSame($playerListItemDto->chanceOfPlaying, $mappedPlayer->chanceOfPlaying);
        $this->assertSame($playerListItemDto->clubName, $mappedPlayer->clubName);
    }

    public function testItCreatesPlayer(): void
    {
        // Arrange
        $dto = new AdminPlayerDto(
            firstName: 'Erling',
            lastName: 'Haaland',
            position: 'FWD',
            priceInTenths: 150,
            availabilityStatus: 'AVAILABLE',
            chanceOfPlaying: 100,
            clubId: '01a067ff-96bd-700e-a744-413e54072458'
        );
        $commandBusMock = $this->createMock(MessageBusInterface::class);

        // Act
        $commandBusMock->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(fn (RegisterPlayerCommand $command): bool => $command->firstName === $dto->firstName
                && $command->lastName === $dto->lastName
                && $command->positionCode === $dto->position
                && $command->initialPrice === $dto->priceInTenths
                && $command->statusType === $dto->availabilityStatus
                && $command->chanceOfPlaying === $dto->chanceOfPlaying
                && $command->clubId === $dto->clubId))
            ->willReturn(new Envelope(new \stdClass()));

        // Act
        $adapter = new PlayersModuleAdapter(
            $commandBusMock,
            $this->createStub(MessageBusInterface::class),
        );

        $adapter->createPlayer($dto);
    }

    public function testItEditsPlayer(): void
    {
        // Arrange
        $dto = new AdminPlayerDto(
            id: '123e4567-e89b-12d3-a456-426614174000',
            firstName: 'Erling',
            lastName: 'Haaland',
            position: 'FWD',
            priceInTenths: 150,
            availabilityStatus: 'AVAILABLE',
            chanceOfPlaying: 100,
            clubId: '01a067ff-96bd-700e-a744-413e54072458'
        );
        $commandBusMock = $this->createMock(MessageBusInterface::class);

        // Act
        $commandBusMock->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(fn (EditPlayerCommand $command): bool => $command->firstName === $dto->firstName
                && $command->lastName === $dto->lastName
                && $command->position === $dto->position
                && $command->priceInTenths === $dto->priceInTenths
                && $command->availabilityStatus === $dto->availabilityStatus
                && $command->chanceOfPlaying === $dto->chanceOfPlaying
                && $command->clubId === $dto->clubId))
            ->willReturn(new Envelope(new \stdClass()));

        // Act
        $adapter = new PlayersModuleAdapter(
            $commandBusMock,
            $this->createStub(MessageBusInterface::class),
        );

        $adapter->editPlayer($dto);
    }

    public function testItDeletesPlayer(): void
    {
        // Arrange
        $playerId = '123e4567-e89b-12d3-a456-426614174000';
        $commandBusMock = $this->createMock(MessageBusInterface::class);

        // Assert
        $commandBusMock->expects($this->once())
            ->method('dispatch')
            ->with($this->equalTo(new DeletePlayerCommand(Uuid::fromString($playerId))))
            ->willReturn(new Envelope(new \stdClass()));

        // Act
        $adapter = new PlayersModuleAdapter(
            $commandBusMock,
            $this->createStub(MessageBusInterface::class),
        );

        $adapter->deletePlayer($playerId);
    }
}
