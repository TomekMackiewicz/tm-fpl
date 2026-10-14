<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Domain\Aggregate;

use Symfony\Component\Uid\Uuid;

class Club
{
    private readonly Uuid $id;

    private function __construct(
        private readonly string $fullName,
        private readonly string $shortName,
        // TODO - logo, stadium, shirt
    ) {
        $this->id = Uuid::v7();
    }

    public static function create(
        string $fullName,
        string $shortName,
    ): self {
        return new self($fullName, $shortName);
    }

    public function validate(): void
    {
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
