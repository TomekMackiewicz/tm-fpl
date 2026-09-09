<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Infrastructure\Specification;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use Doctrine\DBAL\Result;
use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\DuplicatePlayerException;
use Fantasy\Players\Infrastructure\Specification\PlayerIsUniqueSpecification;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Override;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class PlayerIsUniqueSpecificationTest extends TestCase
{
    private Player $player;
    private Connection&MockObject $connection;
    private QueryBuilder&MockObject $queryBuilder;
    private Result&MockObject $result;
    private PlayerIsUniqueSpecification $specification;

    #[Override]
    protected function setUp(): void
    {
        $this->player = Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::FORWARD,
            Uuid::v7(),
            Price::fromFloat(14.5),
            AvailabilityStatus::custom('Injured', 25),
        );
        $this->connection = $this->createMock(Connection::class);
        $this->queryBuilder = $this->createMock(QueryBuilder::class);
        $this->result = $this->createMock(Result::class);
        $this->specification = new PlayerIsUniqueSpecification(
            $this->connection
        );
    }

    public function testItIsSattisfiedWhenPlayerIsUnique(): void
    {
        // Arrange
        $this->connection
            ->expects($this->once())
            ->method('createQueryBuilder')
            ->willReturn($this->queryBuilder);
        $this->queryBuilder
            ->expects($this->once())
            ->method('executeQuery')
            ->willReturn($this->result);
        $this->result
            ->expects($this->once())
            ->method('rowCount')
            ->willReturn(0);

        // Act
        $result = $this->specification->isSatisfiedBy($this->player);

        // Assert
        $this->assertTrue($result);
    }

    public function testItIsNotSattisfiedWhenPlayerIsNotUnique(): void
    {
        // Arrange
        $this->connection
            ->expects($this->once())
            ->method('createQueryBuilder')
            ->willReturn($this->queryBuilder);
        $this->queryBuilder
            ->expects($this->once())
            ->method('executeQuery')
            ->willReturn($this->result);
        $this->result
            ->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);
        
        // Assert
        $this->expectException(DuplicatePlayerException::class);

        // Act
        $result = $this->specification->isSatisfiedBy($this->player);
    }
}
