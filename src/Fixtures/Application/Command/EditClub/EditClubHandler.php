<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\EditClub;

use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class EditClubHandler
{
    public function __construct(
        private ClubRepositoryInterface $clubRepository,
    ) {
    }

    public function __invoke(EditClubCommand $command): void
    {
        $id = Uuid::fromString($command->id);
        $club = $this->clubRepository->get($id);

        if (!$club instanceof Club) {
            throw ClubNotFoundException::forId($id);
        }

        $club->edit(
            $command->fullName,
            $command->shortName,
        );

        $club->validate($club);

        $this->clubRepository->save($club);
    }
}
