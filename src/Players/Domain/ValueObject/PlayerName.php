<?php

declare(strict_types=1);

namespace Fpl\Players\Domain\ValueObject;

use DomainException;

final readonly class PlayerName
{
    private function __construct(
        private string $firstName,
        private string $lastName,
        private string $displayName
    ) {}

    public static function fromStrings(string $firstName, string $lastName, ?string $displayName = null): self
    {
        $cleanFirstName = trim($firstName);
        $cleanLastName = trim($lastName);

        if (empty($cleanFirstName) || empty($cleanLastName)) {
            throw new DomainException('Imię oraz nazwisko piłkarza są wymagane i nie mogą być puste.');
        }

        // Jeśli nie podano nazwy wyświetlanej, domyślnie tworzymy ją jako "I. Nazwisko" lub samo "Nazwisko"
        $cleanDisplayName = $displayName ? trim($displayName) : sprintf('%s. %s', mb_substr($cleanFirstName, 0, 1), $cleanLastName);

        if (empty($cleanDisplayName)) {
            throw new DomainException('Nazwa wyświetlana nie może być pusta.');
        }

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

    /**
     * Zwraca nazwę sformatowaną specjalnie pod interfejs gry (np. na koszulkę)
     */
    public function toDisplay(): string
    {
        return $this->displayName;
    }

    /**
     * Zwraca pełne personalia (np. do protokołu meczowego lub wyszukiwarki)
     */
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
