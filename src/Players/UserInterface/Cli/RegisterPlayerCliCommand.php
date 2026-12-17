<?php

declare(strict_types=1);

namespace Fantasy\Players\UserInterface\Cli;

use Fantasy\Players\Application\Command\RegisterPlayer\RegisterPlayerCommand as ApplicationRegisterPlayerCommand;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;

#[AsCommand(
    name: 'fantasy:player:register',
    description: 'Register new player. Example: bin/console fantasy:player:register Erling Haaland FWD 15 Available 100 01a0635a-6774-75de-a559-23e47fe5589f 12 Desc'
)]
final class RegisterPlayerCliCommand extends Command
{
    public function __construct(
        private readonly MessageBusInterface $commandBus,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('firstName', InputArgument::REQUIRED)
            ->addArgument('lastName', InputArgument::REQUIRED)
            ->addArgument('position', InputArgument::REQUIRED)
            ->addArgument('price', InputArgument::REQUIRED)
            ->addArgument('statusType', InputArgument::REQUIRED)
            ->addArgument('chanceOfPlaying', InputArgument::REQUIRED)
            ->addArgument('clubId');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        /** @var string $firstName */
        $firstName = $input->getArgument('firstName');
        /** @var string $lastName */
        $lastName = $input->getArgument('lastName');
        /** @var string $positionCode */
        $positionCode = $input->getArgument('position');
        /** @var int $initialPrice */
        $initialPrice = $input->getArgument('price');
        /** @var string $statusType */
        $statusType = $input->getArgument('statusType');
        /** @var int $chanceOfPlaying */
        $chanceOfPlaying = $input->getArgument('chanceOfPlaying');
        /** @var ?string $clubId */
        $clubId = $input->getArgument('clubId');

        try {
            $command = new ApplicationRegisterPlayerCommand(
                name: PlayerName::fromStrings($firstName, $lastName),
                position: Position::from($positionCode),
                initialPrice: Price::fromInt($initialPrice),
                availabilityStatus: AvailabilityStatus::custom(
                    $statusType,
                    $chanceOfPlaying,
                ),
                clubId: null !== $clubId ? Uuid::fromString($clubId) : null,
            );

            $this->commandBus->dispatch($command);

            $io->success('player.registration.success');

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $io->error($e->getPrevious()?->getMessage() ?? $e->getMessage());

            return Command::FAILURE;
        }
    }
}
