<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Dto;

final readonly class FixtureListItemDto
{
    public function __construct(
        public string $id = '',
        public string $gameweekId = '',
        public string $homeClubId = '',
        public string $awayClubId = '',
        public ?\DateTimeImmutable $matchDate = null,
        public string $status = '',
        public int $homeGoals = 0,
        public int $awayGoals = 0,
    ) {
    }
}
