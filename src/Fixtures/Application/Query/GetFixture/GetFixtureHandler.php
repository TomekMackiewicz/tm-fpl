<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Query\GetFixture;

use Fantasy\Fixtures\Application\Dto\FixtureDto;
use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Fantasy\Fixtures\Domain\Exception\FixtureNotFoundException;
use Fantasy\Fixtures\Domain\Repository\FixtureRepositoryInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

#[AsMessageHandler]
final readonly class GetFixtureHandler
{
    public function __construct(
        private FixtureRepositoryInterface $repository,
    ) {
    }

    public function __invoke(GetFixtureQuery $query): FixtureDto
    {
        $id = Uuid::fromString($query->id);
        $fixture = $this->repository->get($id);

        if (!$fixture instanceof Fixture) {
            throw FixtureNotFoundException::forId($id);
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
