<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\RegisterClub;

use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class RegisterClubHandler
{
    public function __construct(
        private ClubRepositoryInterface $clubRepository,
    ) {
    }

    public function __invoke(RegisterClubCommand $command): void
    {
        $club = Club::register(
            $command->fullName,
            $command->shortName,
        );

        $club->validate($club);

        $this->clubRepository->save($club);
    }
}
