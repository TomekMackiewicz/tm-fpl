<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Query\GetPlayers;

use Fantasy\Admin\Domain\Dto\PaginatedAdminPlayerDto;
use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetPlayersHandler
{
    public function __construct(
        private AdminPlayerProviderInterface $playerProvider,
    ) {
    }

    public function __invoke(GetPlayersQuery $query): PaginatedAdminPlayerDto
    {
        return $this->playerProvider->getListForAdminPanel($query->page, $query->limit, $query->filters);
    }
}
