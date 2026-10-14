<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Exception;

final class ClubNameEmptyException extends \DomainException
{
    public static function clubNameEmpty(): self
    {
        return new self('club.registration.empty_name');
    }
}
