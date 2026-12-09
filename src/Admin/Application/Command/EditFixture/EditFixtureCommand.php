<?php

declare(strict_types=1);

namespace Fantasy\Admin\Application\Command\EditFixture;

use Fantasy\Admin\Domain\Dto\AdminFixtureDto;

final readonly class EditFixtureCommand
{
    public function __construct(
        public AdminFixtureDto $fixtureData,
    ) {
    }
}
