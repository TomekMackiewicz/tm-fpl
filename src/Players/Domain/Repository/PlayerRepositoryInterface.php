<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Repository;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Symfony\Component\Uid\Uuid;

interface PlayerRepositoryInterface
{
    /**
     * @throws PlayerNotFoundException
     */
    public function get(Uuid $id): ?Player;

    /**
     * @param array<string, int|string|null> $filters
     *
     * @return array<int, array{
     *  id: string,
     *  first_name: string,
     *  last_name: string,
     *  position: string,
     *  price_in_tenths: int,
     *  availability_status: string,
     *  chance_of_playing: int,
     *  full_name: ?string
     * }>
     */
    public function getListForAdminPanel(int $page, int $limit, array $filters): array;

    /**
     * @param array<string, int|string|null> $filters
     */
    public function countForAdminPanel(array $filters): int;

    public function save(Player $player): void;

    public function delete(Player $player): void;
}
