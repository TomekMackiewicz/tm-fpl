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
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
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
        // $playerId = Uuid::v7();
        $playerId = Uuid::fromString('123e4567-e89b-12d3-a456-426614174000');
        $clubId = Uuid::v7();
        $playerDto = new PlayerDto(
            $playerId,
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::from('FWD'),
            Price::fromInt(150),
            AvailabilityStatus::available(),
            $clubId,
        );
        $messageBusMock = $this->createMock(MessageBusInterface::class);
        $envelope = new Envelope(new GetPlayerQuery($playerId), [
            new HandledStamp($playerDto, GetPlayerHandler::class),
        ]);
        $messageBusMock->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(fn (GetPlayerQuery $query): bool => $query->id->equals($playerId)))
            ->willReturn($envelope);
        $adapter = new PlayersModuleAdapter(
            $this->createStub(MessageBusInterface::class),
            $messageBusMock,
        );

        // Act
        $result = $adapter->getPlayerForAdminPanel($playerId->toString());

        // Assert
        $this->assertInstanceOf(AdminPlayerDto::class, $result);
        $this->assertSame($playerId->toString(), $result->id);
        $this->assertSame($playerDto->name->firstName(), $result->firstName);
        $this->assertSame($playerDto->name->lastName(), $result->lastName);
        $this->assertSame($playerDto->position->value, $result->position);
        $this->assertSame($playerDto->price->inTenths(), $result->priceInTenths);
        $this->assertSame($playerDto->availabilityStatus->type(), $result->availabilityStatus);
        $this->assertSame($playerDto->availabilityStatus->chance(), $result->chanceOfPlaying);
        $this->assertSame($playerDto->clubId?->toString(), $result->clubId);
    }

    public function testItGetsListForAdminPanel(): void
    {
        // Arrange
        $playerId = Uuid::fromString('01a067ff-96bd-700e-a744-413e54072458');
        $playerListItemDto = new PlayerListItemDto(
            $playerId,
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::from('FWD'),
            Price::fromInt(150),
            AvailabilityStatus::available(),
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
        $this->assertSame($playerListItemDto->id->toString(), $mappedPlayer->id);
        $this->assertSame($playerListItemDto->name->firstName(), $mappedPlayer->firstName);
        $this->assertSame($playerListItemDto->name->lastName(), $mappedPlayer->lastName);
        $this->assertSame($playerListItemDto->position->value, $mappedPlayer->position);
        $this->assertSame($playerListItemDto->price->inTenths(), $mappedPlayer->priceInTenths);
        $this->assertSame($playerListItemDto->availabilityStatus->type(), $mappedPlayer->availabilityStatus);
        $this->assertSame($playerListItemDto->availabilityStatus->chance(), $mappedPlayer->chanceOfPlaying);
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
            availabilityStatus: 'Available',
            chanceOfPlaying: 100,
            clubId: '01a067ff-96bd-700e-a744-413e54072458'
        );
        $commandBusMock = $this->createMock(MessageBusInterface::class);

        // Assert
        $commandBusMock->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(fn (RegisterPlayerCommand $command): bool => $command->name->firstName() === $dto->firstName
                && $command->name->lastName() === $dto->lastName
                && $command->position->value === $dto->position
                && $command->initialPrice->inTenths() === $dto->priceInTenths
                && $command->availabilityStatus->type() === $dto->availabilityStatus
                && $command->availabilityStatus->chance() === $dto->chanceOfPlaying
                && $command->clubId?->toString() === $dto->clubId))
            ->willReturn(new Envelope(new \stdClass()));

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
            availabilityStatus: 'Available',
            chanceOfPlaying: 100,
            clubId: '01a067ff-96bd-700e-a744-413e54072458'
        );
        $commandBusMock = $this->createMock(MessageBusInterface::class);

        // Assert
        $commandBusMock->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(fn (EditPlayerCommand $command): bool => $command->name->firstName() === $dto->firstName
                && $command->name->lastName() === $dto->lastName
                && $command->position->value === $dto->position
                && $command->price->inTenths() === $dto->priceInTenths
                && $command->availabilityStatus->type() === $dto->availabilityStatus
                && $command->availabilityStatus->chance() === $dto->chanceOfPlaying
                && $command->clubId?->toString() === $dto->clubId))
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
