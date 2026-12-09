<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Dto;

use Fantasy\Fixtures\Domain\ValueObject\FixtureStatus;
use Fantasy\Fixtures\Domain\ValueObject\Score;
use Symfony\Component\Uid\Uuid;

final readonly class FixtureDto
{
    public function __construct(
        public Uuid $id,
        public Uuid $gameweekId,
        public Uuid $homeClubId,
        public Uuid $awayClubId,
        public \DateTimeImmutable $matchDate,
        public FixtureStatus $status,
        public ?Score $score,
    ) {
    }
}
