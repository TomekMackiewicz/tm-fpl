<?php

declare(strict_types=1);

namespace Fantasy\Admin\Domain\Dto;

final class AdminFixtureDto
{
    public function __construct(
        public string $id = '',
        public string $gameweekId = '',
        public string $homeClubId = '',
        public string $homeClubName = '',
        public string $awayClubId = '',
        public string $awayClubName = '',
        public ?string $matchDate = null,
        public string $status = '',
        public ?int $homeGoals = 0,
        public ?int $awayGoals = 0,
    ) {
    }
}
