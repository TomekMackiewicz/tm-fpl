<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\EditFixture;

final readonly class EditFixtureCommand
{
    public function __construct(
        public string $id,
        public string $gameweekId,
        public string $homeClubId,
        public string $awayClubId,
        public string $matchDate,
        public string $status,
        public ?int $homeGoals = 0,
        public ?int $awayGoals = 0,
    ) {
    }
}
