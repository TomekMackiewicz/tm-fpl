<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Fixtures\Application\Command\DeleteClub;

use Fantasy\Fixtures\Application\Command\DeleteClub\DeleteClubCommand;
use Fantasy\Fixtures\Application\Command\DeleteClub\DeleteClubHandler;
use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class DeleteClubHandlerTest extends TestCase
{
    private ClubRepositoryInterface&MockObject $clubRepositoryMock;
    private Club&MockObject $clubMock;
    private DeleteClubHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->clubRepositoryMock = $this->createMock(ClubRepositoryInterface::class);
        $this->clubMock = $this->createMock(Club::class);

        $this->handler = new DeleteClubHandler(
            $this->clubRepositoryMock,
        );
    }

    public function testItThrowsExceptionIfClubNotFound(): void
    {
        // Arrange
        $command = new DeleteClubCommand(
            Uuid::v7(),
        );

        $this->clubRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->clubId)
            ->willReturn(null);

        // Assert
        $this->expectException(ClubNotFoundException::class);

        $this->clubMock
            ->expects($this->never())
            ->method('delete');

        // Act
        ($this->handler)($command);
    }

    public function testItDeletesClub(): void
    {
        // Arrange
        $command = new DeleteClubCommand(
            Uuid::v7(),
        );

        $this->clubRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->clubId)
            ->willReturn($this->clubMock);

        $this->clubMock
            ->expects($this->once())
            ->method('delete');

        // Assert
        $this->clubRepositoryMock
            ->expects($this->once())
            ->method('delete');

        // Act
        ($this->handler)($command);
    }
}
