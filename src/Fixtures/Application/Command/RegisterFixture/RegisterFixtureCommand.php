<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\RegisterFixture;

final readonly class RegisterFixtureCommand
{
    public function __construct(
        public string $gameweekId,
        public string $homeClubId,
        public string $awayClubId,
        public \DateTimeImmutable $matchDate,
        public string $status,
        public ?int $homeGoals = 0,
        public ?int $awayGoals = 0,
    ) {
    }
}
