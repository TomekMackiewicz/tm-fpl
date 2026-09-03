<?php

declare(strict_types=1);

namespace Fantasy\Players\Domain\ValueObject;

final readonly class PlayerName
{
    private function __construct(
        private string $firstName,
        private string $lastName,
        private string $displayName,
    ) {
    }

    public static function fromStrings(string $firstName, string $lastName, ?string $displayName = null): self
    {
        $cleanFirstName = trim($firstName);
        $cleanLastName = trim($lastName);
        $cleanDisplayName = $displayName ? trim($displayName) : sprintf('%s. %s', mb_substr($cleanFirstName, 0, 1), $cleanLastName);

        return new self($cleanFirstName, $cleanLastName, $cleanDisplayName);
    }

    public function firstName(): string
    {
        return $this->firstName;
    }

    public function lastName(): string
    {
        return $this->lastName;
    }

    public function toDisplay(): string
    {
        return $this->displayName;
    }

    public function toFull(): string
    {
        return sprintf('%s %s', $this->firstName, $this->lastName);
    }

    public function equals(self $other): bool
    {
        return $this->firstName === $other->firstName
            && $this->lastName === $other->lastName
            && $this->displayName === $other->displayName;
    }
}
