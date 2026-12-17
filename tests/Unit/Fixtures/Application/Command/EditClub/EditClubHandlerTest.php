<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Fixtures\Application\Command\EditClub;

use Fantasy\Fixtures\Application\Command\EditClub\EditClubCommand;
use Fantasy\Fixtures\Application\Command\EditClub\EditClubHandler;
use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class EditClubHandlerTest extends TestCase
{
    private ClubRepositoryInterface&MockObject $clubRepositoryMock;
    private EditClubHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->clubRepositoryMock = $this->createMock(ClubRepositoryInterface::class);
        $this->handler = new EditClubHandler(
            $this->clubRepositoryMock,
        );
    }

    public function testItThrowsExceptionIfClubNotFound(): void
    {
        // Arrange
        $command = new EditClubCommand(
            Uuid::fromString('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f'),
            'Manchester United',
            'MUN',
        );

        // Assert
        $this->clubRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->id)
            ->willReturn(null);

        $this->clubRepositoryMock
            ->expects($this->never())
            ->method('save')
            ->with($this->isInstanceOf(Club::class));

        $this->expectException(ClubNotFoundException::class);

        // Act
        ($this->handler)($command);
    }

    public function testItThrowsExceptionIfClubInvalid(): void
    {
        // Arrange
        $command = new EditClubCommand(
            Uuid::fromString('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f'),
            'Manchestrer United',
            '',
        );
        $club = Club::register(
            'Manchestrer United',
            '',
        );

        // Assert
        $this->clubRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->id)
            ->willReturn($club);

        $this->clubRepositoryMock
            ->expects($this->never())
            ->method('save')
            ->with($this->isInstanceOf(Club::class));

        $this->expectException(\DomainException::class);

        // Act
        ($this->handler)($command);
    }

    public function testItEditsPlayer(): void
    {
        // Arrange
        $command = new EditClubCommand(
            Uuid::fromString('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f'),
            'Manchestrer United',
            'MUN',
        );
        $club = Club::register(
            'Manchestrer United',
            'MUN',
        );

        // Assert
        $this->clubRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->id)
            ->willReturn($club);

        $this->clubRepositoryMock
            ->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Club::class));

        // Act
        ($this->handler)($command);
    }
}
