<?php

declare(strict_types=1);

namespace Fantasy\Admin\Infrastructure\Adapter;

use Fantasy\Admin\Domain\Dto\AdminClubDto;
use Fantasy\Admin\Domain\Dto\AdminFixtureDto;
use Fantasy\Admin\Domain\Dto\PaginatedAdminClubDto;
use Fantasy\Admin\Domain\Dto\PaginatedAdminFixtureDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Fantasy\Fixtures\Application\Command\DeleteClub\DeleteClubCommand;
use Fantasy\Fixtures\Application\Command\EditClub\EditClubCommand;
use Fantasy\Fixtures\Application\Command\EditFixture\EditFixtureCommand;
use Fantasy\Fixtures\Application\Command\RegisterClub\RegisterClubCommand;
use Fantasy\Fixtures\Application\Command\RegisterFixture\RegisterFixtureCommand;
use Fantasy\Fixtures\Application\Dto\ClubDto;
use Fantasy\Fixtures\Application\Dto\ClubListItemDto;
use Fantasy\Fixtures\Application\Dto\FixtureDto;
use Fantasy\Fixtures\Application\Dto\FixtureListItemDto;
use Fantasy\Fixtures\Application\Dto\PaginatedClubListDto;
use Fantasy\Fixtures\Application\Dto\PaginatedFixtureListDto;
use Fantasy\Fixtures\Application\Query\GetClub\GetClubQuery;
use Fantasy\Fixtures\Application\Query\GetClubList\GetClubListQuery;
use Fantasy\Fixtures\Application\Query\GetClubs\GetClubsQuery;
use Fantasy\Fixtures\Application\Query\GetFixture\GetFixtureQuery;
use Fantasy\Fixtures\Application\Query\GetFixtureList\GetFixtureListQuery;
use Fantasy\Fixtures\Domain\ValueObject\FixtureStatus;
use Fantasy\Fixtures\Domain\ValueObject\Score;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;

final class FixturesModuleAdapter implements AdminFixtureProviderInterface
{
    use HandleTrait;

    public function __construct(
        private readonly MessageBusInterface $commandBus,
        private readonly MessageBusInterface $queryBus,
    ) {
        $this->messageBus = $queryBus;
    }

    public function getClubForAdminPanel(string $id): AdminClubDto
    {
        /** @var ClubDto $clubDto */
        $clubDto = $this->handle(new GetClubQuery(Uuid::fromString($id)));

        return new AdminClubDto(
            $clubDto->id->toString(),
            $clubDto->fullName,
            $clubDto->shortName,
        );
    }

    public function getFixtureForAdminPanel(string $id): AdminFixtureDto
    {
        /** @var FixtureDto $fixtureDto */
        $fixtureDto = $this->handle(new GetFixtureQuery(Uuid::fromString($id)));

        return new AdminFixtureDto(
            id: $fixtureDto->id->toString(),
            gameweekId: $fixtureDto->gameweekId->toString(),
            homeClubId: $fixtureDto->homeClubId->toString(),
            awayClubId: $fixtureDto->awayClubId->toString(),
            matchDate: $fixtureDto->matchDate->format('Y-m-d H:i'),
            status: $fixtureDto->status->value,
            homeGoals: $fixtureDto->score?->homeGoals,
            awayGoals: $fixtureDto->score?->awayGoals,
        );
    }

    public function getClubListForAdminPanel(int $page, int $limit): PaginatedAdminClubDto
    {
        /** @var PaginatedClubListDto $paginatedClubListDto */
        $paginatedClubListDto = $this->handle(new GetClubListQuery(
            page: max(1, $page),
            limit: $limit,
        ));

        $clubs = array_map(fn (ClubListItemDto $club): AdminClubDto => new AdminClubDto(
            $club->id->toString(),
            $club->fullName,
            $club->shortName,
        ), $paginatedClubListDto->clubs);

        return new PaginatedAdminClubDto(
            $clubs,
            $paginatedClubListDto->totalItems,
            $paginatedClubListDto->currentPage,
            $paginatedClubListDto->limit,
        );
    }

    public function getFixturesListForAdminPanel(int $page, int $limit): PaginatedAdminFixtureDto
    {
        /** @var PaginatedFixtureListDto $paginatedFixtureListDto */
        $paginatedFixtureListDto = $this->handle(new GetFixtureListQuery(
            page: max(1, $page),
            limit: $limit,
        ));

        $fixtures = array_map(fn (FixtureListItemDto $fixture): AdminFixtureDto => new AdminFixtureDto(
            id: $fixture->id->toString(),
            gameweekId: $fixture->gameweekId->toString(),
            homeClubName: $fixture->homeClubName,
            awayClubName: $fixture->awayClubName,
            matchDate: $fixture->matchDate->format('Y-m-d h:i'),
            status: $fixture->status->value,
            homeGoals: $fixture->score->homeGoals,
            awayGoals: $fixture->score->awayGoals,
        ), $paginatedFixtureListDto->fixtures);

        return new PaginatedAdminFixtureDto(
            $fixtures,
            $paginatedFixtureListDto->totalItems,
            $paginatedFixtureListDto->currentPage,
            $paginatedFixtureListDto->limit,
        );
    }

    /**
     * @return array<AdminClubDto>
     */
    public function getAllClubs(): array
    {
        /** @var array<ClubListItemDto> $clubs */
        $clubs = $this->handle(new GetClubsQuery());

        return array_map(fn (ClubListItemDto $club): AdminClubDto => new AdminClubDto(
            $club->id->toString(),
            $club->fullName,
            $club->shortName,
        ), $clubs);
    }

    public function createClub(AdminClubDto $clubData): void
    {
        $this->commandBus->dispatch(new RegisterClubCommand(
            $clubData->fullName,
            $clubData->shortName,
        ));
    }

    public function createFixture(AdminFixtureDto $fixtureData): void
    {
        $this->commandBus->dispatch(new RegisterFixtureCommand(
            Uuid::fromString($fixtureData->gameweekId),
            Uuid::fromString($fixtureData->homeClubId),
            Uuid::fromString($fixtureData->awayClubId),
            new \DateTimeImmutable((string) $fixtureData->matchDate),
            FixtureStatus::from($fixtureData->status),
            Score::from($fixtureData->homeGoals, $fixtureData->awayGoals),
        ));
    }

    public function editClub(AdminClubDto $clubData): void
    {
        $this->commandBus->dispatch(new EditClubCommand(
            Uuid::fromString($clubData->id),
            $clubData->fullName,
            $clubData->shortName,
        ));
    }

    public function editFixture(AdminFixtureDto $fixtureData): void
    {
        $this->commandBus->dispatch(new EditFixtureCommand(
            Uuid::fromString($fixtureData->id),
            Uuid::fromString($fixtureData->gameweekId),
            Uuid::fromString($fixtureData->homeClubId),
            Uuid::fromString($fixtureData->awayClubId),
            new \DateTimeImmutable((string) $fixtureData->matchDate),
            FixtureStatus::from($fixtureData->status),
            Score::from($fixtureData->homeGoals, $fixtureData->awayGoals),
        ));
    }

    public function deleteClub(string $id): void
    {
        $this->commandBus->dispatch(new DeleteClubCommand(
            Uuid::fromString($id),
        ));
    }
}
