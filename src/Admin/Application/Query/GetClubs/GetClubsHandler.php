<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Query\GetClubs;

use Fantasy\Admin\Domain\Dto\PaginatedAdminClubDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetClubsHandler
{
    public function __construct(
        private AdminFixtureProviderInterface $clubProvider,
    ) {
    }

    public function __invoke(GetClubsQuery $query): PaginatedAdminClubDto
    {
        return $this->clubProvider->getClubListForAdminPanel($query->page, $query->limit);
    }
}
