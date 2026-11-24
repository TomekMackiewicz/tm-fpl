<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Fixtures\Domain\Aggregate;

use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Exception\ClubNameEmptyException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ClubTest extends TestCase
{
    public function testItRegistersClub(): void
    {
        // Arrange
        $fullName = 'Arsenal';
        $shortName = 'ARS';

        // Act
        $club = Club::register($fullName, $shortName);

        // Assert
        $this->assertInstanceOf(Club::class, $club);
        $this->assertSame($fullName, $club->getFullName());
        $this->assertSame($shortName, $club->getShortName());
    }

    public function testItEditsClub(): void
    {
        // Arrange
        $club = Club::register('Arsenal', 'ARS');

        // Act
        $club->edit('Chelsea', 'CHE');

        // Assert
        $this->assertSame('Chelsea', $club->getFullName());
        $this->assertSame('CHE', $club->getShortName());
    }

    public function testItPassesValidation(): void
    {
        // Arrange
        $club = Club::register('Arsenal', 'ARS');

        // Assert
        $this->expectNotToPerformAssertions();

        // Act
        $club->validate($club);
    }

    #[DataProvider('invalidClubNamesProvider')]
    public function testItThrowsExceptionWhenClubNameIsEmpty(string $fullName, string $shortName): void
    {
        // Arrange
        $club = Club::register($fullName, $shortName);

        // Assert
        $this->expectException(ClubNameEmptyException::class);

        // Act
        $club->validate($club);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function invalidClubNamesProvider(): iterable
    {
        yield 'Full name empty' => ['', 'ARS'];
        yield 'Short name empty' => ['Arsenal', ''];
        yield 'Both names empty' => ['', ''];
    }
}
