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

    public function save(Player $player): void;
}
