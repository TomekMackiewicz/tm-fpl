<?php

declare(strict_types=1);

namespace Fpl\Players\Domain\Repository;

use Fpl\Players\Domain\Aggregate\Player;
use Fpl\Players\Domain\Exception\PlayerNotFoundException;
use Symfony\Component\Uid\Uuid;

interface PlayerRepositoryInterface
{
    /**
     * @throws PlayerNotFoundException
     */
    public function get(Uuid $id): Player;

    public function save(Player $player): void;
}
