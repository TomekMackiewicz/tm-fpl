<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\CreateFixture;

use Fantasy\Admin\Domain\Dto\AdminFixtureDto;

final readonly class CreateFixtureCommand
{
    public function __construct(
        public AdminFixtureDto $fixtureData,
    ) {
    }
}
