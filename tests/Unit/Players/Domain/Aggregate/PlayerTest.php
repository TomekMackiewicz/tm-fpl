<?php

declare(strict_types=1);

namespace Fantasy\Tests\Unit\Players\Domain\Aggregate;

use Fantasy\Players\Domain\Aggregate\Player;
use Fantasy\Players\Domain\Exception\ChanceOfPlayingOutOfAllowedPercentagesException;
use Fantasy\Players\Domain\Exception\InvalidStatusTypeException;
use Fantasy\Players\Domain\Exception\PlayerPriceOutOfRangeException;
use Fantasy\Players\Domain\Exception\PlayerRegistrationException;
use Fantasy\Players\Domain\Exception\PlayerUpdateException;
use Fantasy\Players\Domain\Specification\ChanceOfPlayingWithinAllowedPercentagesSpecification;
use Fantasy\Players\Domain\Specification\EditPlayerSpecificationChainInterface;
use Fantasy\Players\Domain\Specification\PriceRangeSpecification;
use Fantasy\Players\Domain\Specification\RegisterPlayerSpecificationChainInterface;
use Fantasy\Players\Domain\Specification\StatusTypeSpecification;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Uid\UuidV7;

final class PlayerTest extends TestCase
{
    public function testItRegistersPlayer(): void
    {
        // Arrange
        $name = PlayerName::fromStrings('Erling', 'Haaland');
        $position = Position::from('FWD');
        $price = Price::fromInt(150);
        $status = AvailabilityStatus::available();
        $clubId = Uuid::v7();

        // Act
        $player = Player::register($name, $position, $price, $status, $clubId);

        // Assert
        $this->assertInstanceOf(UuidV7::class, $player->getId());
        $this->assertSame($name, $player->getName());
        $this->assertSame($position, $player->getPosition());
        $this->assertSame($price, $player->getPrice());
        $this->assertSame($status, $player->getAvailabilityStatus());
        $this->assertTrue($player->getClubId()?->equals($clubId));
    }

    public function testItRegistersPlayerWithoutClub(): void
    {
        // Act
        $player = $this->createDefaultPlayer();

        // Assert
        $this->assertNull($player->getClubId());
    }

    public function testItEditsPlayer(): void
    {
        // Arrange
        $player = $this->createDefaultPlayer();
        $newName = PlayerName::fromStrings('Cole', 'Palmer');
        $newPosition = Position::from('MID');
        $newPrice = Price::fromInt(110);
        $newStatus = AvailabilityStatus::custom('Injured', 25);
        $newClubId = Uuid::v7();

        // Act
        $player->edit($newName, $newPosition, $newPrice, $newStatus, $newClubId);

        // Assert
        $this->assertSame($newName, $player->getName());
        $this->assertSame($newPosition, $player->getPosition());
        $this->assertSame($newPrice, $player->getPrice());
        $this->assertSame($newStatus, $player->getAvailabilityStatus());
        $this->assertTrue($player->getClubId()?->equals($newClubId));
    }

    public function testItValidatesRegistrationSuccessfully(): void
    {
        // Arrange
        $player = $this->createDefaultPlayer();
        $specChain = $this->createMock(RegisterPlayerSpecificationChainInterface::class);

        // Assert
        $specChain->expects($this->once())
            ->method('isSatisfiedBy')
            ->with($player);

        // Act
        $player->validateRegistration($specChain);
    }

    public function testItThrowsPlayerRegistrationExceptionWhenSpecificationFails(): void
    {
        // Arrange
        $player = $this->createDefaultPlayer();
        $specChain = $this->createStub(RegisterPlayerSpecificationChainInterface::class);
        $specChain->method('isSatisfiedBy')
            ->willThrowException(new \RuntimeException('Invalid price', 422));

        // Assert
        $this->expectException(PlayerRegistrationException::class);
        $this->expectExceptionMessage('player.register.error. Reason: Invalid price');
        $this->expectExceptionCode(422);

        // Act
        $player->validateRegistration($specChain);
    }

    public function testItValidatesUpdateSuccessfully(): void
    {
        // Arrange
        $player = $this->createDefaultPlayer();
        $specChain = $this->createMock(EditPlayerSpecificationChainInterface::class);

        // Assert
        $specChain->expects($this->once())
            ->method('isSatisfiedBy')
            ->with($player);

        // Act
        $player->validateUpdate($specChain);
    }

    public function testItThrowsPlayerUpdateExceptionWhenSpecificationFails(): void
    {
        // Arrange
        $player = $this->createDefaultPlayer();
        $specChain = $this->createStub(EditPlayerSpecificationChainInterface::class);
        $specChain->method('isSatisfiedBy')
            ->willThrowException(new \RuntimeException('Invalid status', 400));

        // Assert
        $this->expectException(PlayerUpdateException::class);
        $this->expectExceptionMessage('player.update.error. Reason: Invalid status');
        $this->expectExceptionCode(400);

        // Act
        $player->validateUpdate($specChain);
    }

    public function testItTransfersPlayerToNewClub(): void
    {
        // Arrange
        $initialClubId = Uuid::v7();
        $newClubId = Uuid::v7();
        $player = $this->createDefaultPlayer(clubId: $initialClubId);

        // Act
        $player->transferToClub($newClubId);

        // Assert
        $this->assertTrue($player->getClubId()?->equals($newClubId));
    }

    public function testItTransfersFreeAgentToClub(): void
    {
        // Arrange
        $newClubId = Uuid::v7();
        $player = $this->createDefaultPlayer();

        // Act
        $player->transferToClub($newClubId);

        // Assert
        $this->assertTrue($player->getClubId()?->equals($newClubId));
    }

    public function testItThrowsExceptionWhenTransferringToCurrentClub(): void
    {
        // Arrange
        $clubId = Uuid::fromString('123e4567-e89b-12d3-a456-426614174000');
        $sameClubIdDifferentInstance = Uuid::fromString('123e4567-e89b-12d3-a456-426614174000');
        $player = $this->createDefaultPlayer(clubId: $clubId);

        // Assert
        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Player Erling Haaland already in club 123e4567-e89b-12d3-a456-426614174000.');

        // Act
        $player->transferToClub($sameClubIdDifferentInstance);
    }

    public function testItUpdatesPrice(): void
    {
        // Arrange
        $player = $this->createDefaultPlayer();
        $newPrice = Price::fromInt(155);

        // Act
        $player->updatePrice($newPrice);

        // Assert
        $this->assertSame($newPrice, $player->getPrice());
    }

    public function testItIgnoresUpdatingToSamePrice(): void
    {
        // Arrange
        $initialPrice = Price::fromInt(150);
        $samePriceDifferentInstance = Price::fromInt(150);
        $player = Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::from('FWD'),
            $initialPrice,
            AvailabilityStatus::available(),
        );

        // Act
        $player->updatePrice($samePriceDifferentInstance);

        // Assert
        $this->assertSame($initialPrice, $player->getPrice());
    }

    public function testItValidatesUpdatePriceSuccessfully(): void
    {
        // Arrange
        $player = $this->createDefaultPlayer();
        $spec = new PriceRangeSpecification();

        // Assert
        $this->assertSame(150, $player->getPrice()->inTenths());

        // Act
        $player->validateUpdatePrice($spec);
    }

    public function testItThrowsPlayerPriceOutOfRangeExceptionWhenSpecificationFails(): void
    {
        // Arrange
        $player = $this->createPlayerWithPriceToHigh();
        $spec = new PriceRangeSpecification();

        // Assert
        $this->expectException(PlayerPriceOutOfRangeException::class);
        $this->expectExceptionMessage('player.update_price.error. Reason: player.price_out_of_range');

        // Act
        $player->validateUpdatePrice($spec);
    }

    public function testItChangesPosition(): void
    {
        // Arrange
        $player = $this->createDefaultPlayer();
        $newPosition = Position::from('MID');

        // Act
        $player->changePosition($newPosition);

        // Assert
        $this->assertSame($newPosition, $player->getPosition());
    }

    public function testItUpdatesPlayerAvailabilityStatus(): void
    {
        // Arrange
        $player = $this->createDefaultPlayer();
        $newStatus = AvailabilityStatus::custom('Doubtful', 75);

        // Act
        $player->updatePlayerAvailabilityStatus($newStatus);

        // Assert
        $this->assertSame($newStatus, $player->getAvailabilityStatus());
    }

    public function testItValidatesPlayerAvailabilityStatusSuccessfully(): void
    {
        // Arrange
        $player = $this->createDefaultPlayer();
        $statusTypeSpec = new StatusTypeSpecification();
        $chanceSpec = new ChanceOfPlayingWithinAllowedPercentagesSpecification();

        // Assert
        $this->assertSame('Available', $player->getAvailabilityStatus()->type());
        $this->assertSame(100, $player->getAvailabilityStatus()->chance());

        // Act
        $player->validatePlayerAvailabilityStatus($statusTypeSpec, $chanceSpec);
    }

    public function testItThrowsExceptionWhenStatusTypeSpecificationFails(): void
    {
        // Arrange
        $player = $this->createPlayerWithInvalidStatusType();
        $statusTypeSpec = new StatusTypeSpecification();
        $chanceSpec = new ChanceOfPlayingWithinAllowedPercentagesSpecification();

        // Assert
        $this->expectException(InvalidStatusTypeException::class);
        $this->expectExceptionMessage('player.update_availability_status.error. Reason: invalid_status_type');

        // Act
        $player->validatePlayerAvailabilityStatus($statusTypeSpec, $chanceSpec);
    }

    public function testItThrowsExceptionWhenChanceOfPlayingSpecificationFails(): void
    {
        // Arrange
        $player = $this->createPlayerWithInvalidChanceOfPlaying();
        $statusTypeSpec = new StatusTypeSpecification();
        $chanceSpec = new ChanceOfPlayingWithinAllowedPercentagesSpecification();

        // Assert
        $this->expectException(ChanceOfPlayingOutOfAllowedPercentagesException::class);
        $this->expectExceptionMessage('player.update_availability_status.error. Reason: invalid_chance_of_playing');

        // Act
        $player->validatePlayerAvailabilityStatus($statusTypeSpec, $chanceSpec);
    }

    public function testItPullsEmptyDomainEventsByDefault(): void
    {
        // Act
        $player = $this->createDefaultPlayer();

        // Assert
        $this->assertSame([], $player->pullDomainEvents());
    }

    private function createDefaultPlayer(?Uuid $clubId = null): Player
    {
        return Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::from('FWD'),
            Price::fromInt(150),
            AvailabilityStatus::available(),
            $clubId,
        );
    }

    private function createPlayerWithPriceToHigh(?Uuid $clubId = null): Player
    {
        return Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::from('FWD'),
            Price::fromInt(190),
            AvailabilityStatus::available(),
            $clubId,
        );
    }

    private function createPlayerWithInvalidStatusType(?Uuid $clubId = null): Player
    {
        return Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::from('FWD'),
            Price::fromInt(150),
            AvailabilityStatus::custom('Availab', 100),
            $clubId,
        );
    }

    private function createPlayerWithInvalidChanceOfPlaying(?Uuid $clubId = null): Player
    {
        return Player::register(
            PlayerName::fromStrings('Erling', 'Haaland'),
            Position::from('FWD'),
            Price::fromInt(150),
            AvailabilityStatus::custom('Available', 66),
            $clubId,
        );
    }
}
