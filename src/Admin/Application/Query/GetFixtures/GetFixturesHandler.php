<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Query\GetFixtures;

use Fantasy\Admin\Domain\Dto\PaginatedAdminFixtureDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetFixturesHandler
{
    public function __construct(
        private AdminFixtureProviderInterface $fixtureProvider,
    ) {
    }

    public function __invoke(GetFixturesQuery $query): PaginatedAdminFixtureDto
    {
        return $this->fixtureProvider->getFixturesListForAdminPanel($query->page, $query->limit);
    }
}
