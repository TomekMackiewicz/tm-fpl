<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Query\GetFixture;

use Fantasy\Fixtures\Application\Dto\FixtureDto;
use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Fantasy\Fixtures\Domain\Exception\FixtureNotFoundException;
use Fantasy\Fixtures\Domain\Repository\FixtureRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetFixtureHandler
{
    public function __construct(
        private FixtureRepositoryInterface $repository,
    ) {
    }

    public function __invoke(GetFixtureQuery $query): FixtureDto
    {
        $fixture = $this->repository->get($query->id);

        if (!$fixture instanceof Fixture) {
            throw FixtureNotFoundException::forId($query->id);
        }

        return new FixtureDto(
            $fixture->getId(),
            $fixture->getGameweekId(),
            $fixture->getHomeClubId(),
            $fixture->getAwayClubId(),
            $fixture->getMatchDate(),
            $fixture->getStatus(),
            $fixture->getScore(),
        );
    }
}
