<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Fixtures\Application\Command\RegisterClub;

use Fantasy\Fixtures\Application\Command\RegisterClub\RegisterClubCommand;
use Fantasy\Fixtures\Application\Command\RegisterClub\RegisterClubHandler;
use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class RegisterClubHandlerTest extends TestCase
{
    private ClubRepositoryInterface&MockObject $clubRepositoryMock;
    private RegisterClubHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->clubRepositoryMock = $this->createMock(ClubRepositoryInterface::class);
        $this->handler = new RegisterClubHandler(
            $this->clubRepositoryMock,
        );
    }

    public function testShouldSuccessfullyRegisterClubAndSaveToRepository(): void
    {
        // Arrange
        $command = new RegisterClubCommand(
            fullName: 'Manchester United',
            shortName: 'MUN',
        );

        // Assert
        $this->clubRepositoryMock
            ->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Club::class));

        // Act
        ($this->handler)($command);
    }

    public function testShouldPropagateExceptionWhenValidationFails(): void
    {
        // Arrange
        $command = new RegisterClubCommand(
            fullName: '',
            shortName: '',
        );

        // Assert
        $this->expectException(\DomainException::class);

        $this->clubRepositoryMock
            ->expects($this->never())
            ->method('save')
            ->with($this->isInstanceOf(Club::class));

        // Act
        ($this->handler)($command);
    }
}
