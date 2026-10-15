<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Aggregate;

use Fantasy\Fixtures\Domain\Exception\ClubNameEmptyException;
use Symfony\Component\Uid\Uuid;

class Club
{
    private readonly Uuid $id;

    private function __construct(
        private string $fullName,
        private string $shortName,
        // TODO - logo, stadium, shirt
    ) {
        $this->id = Uuid::v7();
    }

    public static function register(
        string $fullName,
        string $shortName,
    ): self {
        return new self($fullName, $shortName);
    }

    public function edit(
        string $fullName,
        string $shortName,
    ): void {
        $this->fullName = $fullName;
        $this->shortName = $shortName;
    }

    public function delete(Uuid $id): void
    {
        // TODO - events? Business rules?
    }

    public function validate(Club $club): void
    {
        $cleanFullName = trim($club->getFullName());
        $cleanShortName = trim($club->getShortName());

        if (empty(trim($cleanFullName)) || empty(trim($cleanShortName))) {
            throw ClubNameEmptyException::clubNameEmpty();
        }
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function getFullName(): string
    {
        return $this->fullName;
    }

    public function getShortName(): string
    {
        return $this->shortName;
    }
}
