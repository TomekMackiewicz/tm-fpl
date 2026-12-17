<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Application\Query\GetPlayer;

use Fantasy\Players\Application\Dto\PlayerDto;
use Fantasy\Players\Application\Query\GetPlayer\GetPlayerHandler;
use Fantasy\Players\Application\Query\GetPlayer\GetPlayerQuery;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Fantasy\Players\Domain\Repository\PlayerRepositoryInterface;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class GetPlayerHandlerTest extends TestCase
{
    private PlayerRepositoryInterface&MockObject $repository;
    private GetPlayerHandler $handler;

    #[\Override]
    protected function setUp(): void
    {
        $this->repository = $this->createMock(PlayerRepositoryInterface::class);
        $this->handler = new GetPlayerHandler($this->repository);
    }

    public function testItThrowsExceptionIfPlayerNotFound(): void
    {
        // Arrange
        $query = new GetPlayerQuery(Uuid::fromString('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f'));

        // Assert
        $this->repository
            ->expects($this->once())
            ->method('get')
            ->with($query->id)
            ->willReturn(null);

        $this->expectException(PlayerNotFoundException::class);

        // Act
        ($this->handler)($query);
    }

    public function testItGetsPlayer(): void
    {
        // Arrange
        $query = new GetPlayerQuery(Uuid::fromString('01a0cf8d-ce3c-71a8-bfe0-74e113fd113f'));
        $clubId = Uuid::v7();
        $player = Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::FORWARD,
            Price::fromFloat(14.5),
            AvailabilityStatus::custom('Injured', 25),
            $clubId,
        );

        // Assert
        $this->repository
            ->expects($this->once())
            ->method('get')
            ->with($query->id)
            ->willReturn($player);

        // Act
        $result = ($this->handler)($query);

        // Assert
        $this->assertEquals(
            new PlayerDto(
                $player->getId(),
                PlayerName::fromStrings('Erling', 'Haaland'),
                Position::from('FWD'),
                Price::fromInt(145),
                AvailabilityStatus::custom('Injured', 25),
                $clubId,
            ),
            $result,
        );
    }
}
