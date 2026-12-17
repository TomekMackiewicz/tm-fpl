<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\EditFixture;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Fantasy\Fixtures\Domain\Exception\FixtureNotFoundException;
use Fantasy\Fixtures\Domain\Repository\FixtureRepositoryInterface;
use Fantasy\Fixtures\Domain\Specification\FixtureSpecificationChainInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class EditFixtureHandler
{
    public function __construct(
        private FixtureRepositoryInterface $fixtureRepository,
        private FixtureSpecificationChainInterface $specificationChain,
    ) {
    }

    public function __invoke(EditFixtureCommand $command): void
    {
        $fixture = $this->fixtureRepository->get($command->id);

        if (!$fixture instanceof Fixture) {
            throw FixtureNotFoundException::forId($command->id);
        }

        $fixture->edit(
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
