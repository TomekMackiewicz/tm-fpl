<?php

declare(strict_types=1);

namespace Fantasy\Admin\Domain\Dto;

final class AdminClubDto
{
    public function __construct(
        public string $id = '',
        public string $fullName = '',
        public string $shortName = '',
    ) {
    }
}
