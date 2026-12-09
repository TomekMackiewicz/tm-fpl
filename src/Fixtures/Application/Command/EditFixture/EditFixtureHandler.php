<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\EditFixture;

use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Fantasy\Fixtures\Domain\Exception\FixtureNotFoundException;
use Fantasy\Fixtures\Domain\Repository\FixtureRepositoryInterface;
use Fantasy\Fixtures\Domain\Specification\FixtureSpecificationChainInterface;
use Fantasy\Fixtures\Domain\ValueObject\FixtureStatus;
use Fantasy\Fixtures\Domain\ValueObject\Score;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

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
        $id = Uuid::fromString($command->id);
        $fixture = $this->fixtureRepository->get($id);

        if (!$fixture instanceof Fixture) {
            throw FixtureNotFoundException::forId($id);
        }

        $fixture->edit(
            Uuid::fromString($command->gameweekId),
            Uuid::fromString($command->homeClubId),
            Uuid::fromString($command->awayClubId),
            new \DateTimeImmutable($command->matchDate),
            FixtureStatus::from($command->status),
            Score::from($command->homeGoals, $command->awayGoals),
        );

        $fixture->validate($this->specificationChain);

        $this->fixtureRepository->save($fixture);
    }
}
