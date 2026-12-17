<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\RegisterFixture;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Fantasy\Fixtures\Domain\Repository\FixtureRepositoryInterface;
use Fantasy\Fixtures\Domain\Specification\FixtureSpecificationChainInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class RegisterFixtureHandler
{
    public function __construct(
        private FixtureRepositoryInterface $fixtureRepository,
        private FixtureSpecificationChainInterface $specificationChain,
    ) {
    }

    public function __invoke(RegisterFixtureCommand $command): void
    {
        $fixture = Fixture::register(
            $command->gameweekId,
            $command->homeClubId,
            $command->awayClubId,
            $command->matchDate,
            $command->status,
            $command->score,
        );

        $fixture->validate($this->specificationChain);

        $this->fixtureRepository->save($fixture);
    }
}
