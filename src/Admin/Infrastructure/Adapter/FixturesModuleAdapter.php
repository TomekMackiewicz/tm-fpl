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
use Fantasy\Fixtures\Application\Command\RegisterClub\RegisterClubCommand;
use Fantasy\Fixtures\Application\Dto\ClubDto;
use Fantasy\Fixtures\Application\Dto\ClubListItemDto;
use Fantasy\Fixtures\Application\Dto\FixtureListItemDto;
use Fantasy\Fixtures\Application\Dto\PaginatedClubListDto;
use Fantasy\Fixtures\Application\Dto\PaginatedFixtureListDto;
use Fantasy\Fixtures\Application\Query\GetClub\GetClubQuery;
use Fantasy\Fixtures\Application\Query\GetClubList\GetClubListQuery;
use Fantasy\Fixtures\Application\Query\GetClubs\GetClubsQuery;
use Fantasy\Fixtures\Application\Query\GetFixtureList\GetFixtureListQuery;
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
        $clubDto = $this->handle(new GetClubQuery($id));

        return new AdminClubDto(
            $clubDto->id,
            $clubDto->fullName,
            $clubDto->shortName,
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
            $club->id,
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
            $fixture->id,
            $fixture->gameweekId,
            $fixture->homeClubId,
            $fixture->awayClubId,
            $fixture->matchDate,
            $fixture->status,
            $fixture->homeGoals,
            $fixture->awayGoals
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
            $club->id,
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

    public function editClub(AdminClubDto $clubData): void
    {
        $this->commandBus->dispatch(new EditClubCommand(
            $clubData->id,
            $clubData->fullName,
            $clubData->shortName,
        ));
    }

    public function deleteClub(string $id): void
    {
        $this->commandBus->dispatch(new DeleteClubCommand(
            Uuid::fromString($id),
        ));
    }
}
