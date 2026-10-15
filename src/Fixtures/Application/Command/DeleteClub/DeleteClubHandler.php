<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\DeleteClub;

use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class DeleteClubHandler
{
    public function __construct(
        private ClubRepositoryInterface $clubRepository,
    ) {
    }

    public function __invoke(DeleteClubCommand $command): void
    {
        $club = $this->clubRepository->get($command->clubId);

        if (!$club instanceof Club) {
            throw ClubNotFoundException::forId($command->clubId);
        }

        $club->delete($command->clubId);

        $this->clubRepository->delete($club);
    }
}
