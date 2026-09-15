<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\Exception;

final class InvalidStatusTypeException extends \DomainException
{
    public static function invalidStatus(): self
    {
        return new self('invalid_status_type');
    }
}
