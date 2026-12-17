<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Application\Command\EditPlayer;

use Fantasy\Players\Application\Command\EditPlayer\EditPlayerCommand;
use Fantasy\Players\Application\Command\EditPlayer\EditPlayerHandler;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\Specification\EditPlayerSpecificationChainInterface;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class EditPlayerHandlerTest extends TestCase
{
    private PlayerRepositoryInterface&MockObject $playerRepositoryMock;
    private EditPlayerSpecificationChainInterface&MockObject $specificationChainMock;
    private EditPlayerHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->playerRepositoryMock = $this->createMock(PlayerRepositoryInterface::class);
        $this->specificationChainMock = $this->createMock(EditPlayerSpecificationChainInterface::class);
        $this->handler = new EditPlayerHandler(
            $this->playerRepositoryMock,
            $this->specificationChainMock,
        );
    }

    public function testItThrowsExceptionIfPlayerNotFound(): void
    {
        // Arrange
        $command = new EditPlayerCommand(
            Uuid::fromString('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f'),
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::from('FWD'),
            Price::fromInt(155),
            AvailabilityStatus::available(),
        );

        // Assert
        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->id)
            ->willReturn(null);

        $this->specificationChainMock
            ->expects($this->never())
            ->method('isSatisfiedBy');

        $this->playerRepositoryMock
            ->expects($this->never())
            ->method('save')
            ->with($this->isInstanceOf(Player::class));

        $this->expectException(PlayerNotFoundException::class);

        // Act
        ($this->handler)($command);
    }

    public function testItThrowsExceptionIfPlayerInvalid(): void
    {
        // Arrange
        $command = new EditPlayerCommand(
            Uuid::fromString('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f'),
            PlayerName::fromStrings('', 'Haaland'),
            Position::from('FWD'),
            Price::fromInt(155),
            AvailabilityStatus::available(),
        );
        $player = Player::register(
            PlayerName::fromStrings('', 'Haaland'),
            Position::FORWARD,
            Price::fromFloat(15.5),
            AvailabilityStatus::custom('Active', 100),
            Uuid::v7(),
        );

        // Assert
        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->id)
            ->willReturn($player);

        $this->specificationChainMock
            ->expects($this->once())
            ->method('isSatisfiedBy')
            ->willThrowException(new \DomainException('Player name cannot be empty.'));

        $this->playerRepositoryMock
            ->expects($this->never())
            ->method('save')
            ->with($this->isInstanceOf(Player::class));

        $this->expectException(\DomainException::class);

        // Act
        ($this->handler)($command);
    }

    public function testItEditsPlayer(): void
    {
        // Arrange
        $command = new EditPlayerCommand(
            Uuid::fromString('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f'),
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::from('FWD'),
            Price::fromInt(155),
            AvailabilityStatus::available(),
        );
        $player = Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::FORWARD,
            Price::fromFloat(15.5),
            AvailabilityStatus::custom('Active', 100),
            Uuid::v7(),
        );

        // Assert
        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('get')
            ->with($command->id)
            ->willReturn($player);

        $this->specificationChainMock
            ->expects($this->once())
            ->method('isSatisfiedBy')
            ->willReturn(true);

        $this->playerRepositoryMock
            ->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Player::class));

        // Act
        ($this->handler)($command);
    }
}
