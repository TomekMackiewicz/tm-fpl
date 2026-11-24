<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Query\GetAllClubs;

use Fantasy\Admin\Domain\Dto\AdminClubDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetAllClubsHandler
{
    public function __construct(
        private AdminFixtureProviderInterface $clubProvider,
    ) {
    }

    /**
     * @return array<AdminClubDto>
     */
    public function __invoke(GetAllClubsQuery $query): array
    {
        return $this->clubProvider->getAllClubs();
    }
}
