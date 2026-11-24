<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Query\GetClub;

use Fantasy\Admin\Domain\Dto\AdminClubDto;
use Fantasy\Admin\Domain\Port\AdminFixtureProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetClubHandler
{
    public function __construct(
        private AdminFixtureProviderInterface $clubProvider,
    ) {
    }

    public function __invoke(GetClubQuery $query): AdminClubDto
    {
        return $this->clubProvider->getClubForAdminPanel($query->id);
    }
}
