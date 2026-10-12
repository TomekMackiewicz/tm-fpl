<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Query\GetPlayer;

use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class GetPlayerHandler
{
    public function __construct(
        private AdminPlayerProviderInterface $playerProvider,
    ) {
    }

    public function __invoke(GetPlayerQuery $query): AdminPlayerDto
    {
        return $this->playerProvider->getPlayerForAdminPanel($query->id);
    }
}
