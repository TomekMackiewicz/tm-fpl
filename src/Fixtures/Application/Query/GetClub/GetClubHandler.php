<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Query\GetClub;

use Fantasy\Fixtures\Application\Dto\ClubDto;
use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class GetClubHandler
{
    public function __construct(
        private ClubRepositoryInterface $repository,
    ) {
    }

    public function __invoke(GetClubQuery $query): ClubDto
    {
        $id = Uuid::fromString($query->id);
        $club = $this->repository->get($id);

        if (!$club instanceof Club) {
            throw ClubNotFoundException::forId($id);
        }

        return new ClubDto(
            $club->getId()->toString(),
            $club->getFullName(),
            $club->getShortName(),
        );
    }
}
