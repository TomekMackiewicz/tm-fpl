<?php

declare(strict_types=1);

namespace Fantasy\Players\UserInterface\Cli;

use Fantasy\Players\Application\Command\RegisterPlayer\RegisterPlayerCommand AS ApplicationRegisterPlayerCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;

#[AsCommand(
    name: 'fantasy:player:register',
    description: 'Register new player. Example: bin/console fantasy:player:register Erling Haaland 01a0635a-6774-75de-a559-23e47fe5589f FWD 15 Available 100'
)]
final class RegisterPlayerCliCommand extends Command
{
    public function __construct(
        private MessageBusInterface $commandBus
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('firstName', InputArgument::REQUIRED)
            ->addArgument('lastName', InputArgument::REQUIRED)
            ->addArgument('clubId', InputArgument::REQUIRED)
            ->addArgument('position', InputArgument::REQUIRED)
            ->addArgument('price', InputArgument::REQUIRED)
            ->addArgument('availabilityStatus', InputArgument::REQUIRED)
            ->addArgument('chanceOfPlaying', InputArgument::REQUIRED);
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
        /** @var string $clubId */
        $clubId = $input->getArgument('clubId');
        /** @var float $initialPrice */
        $initialPrice = $input->getArgument('price');
        /** @var string $availabilityStatus */
        $availabilityStatus = $input->getArgument('availabilityStatus');
        /** @var int $chanceOfPlaying */
        $chanceOfPlaying = $input->getArgument('chanceOfPlaying');

        try {
            $command = new ApplicationRegisterPlayerCommand(
                firstName: $firstName,
                lastName: $lastName,
                displayName: null, // Optional
                positionCode: $positionCode,
                clubId: Uuid::fromString($clubId),
                initialPrice: (float) $initialPrice,
                availabilityStatus: $availabilityStatus,
                chanceOfPlaying: (int) $chanceOfPlaying,
            );

            $this->commandBus->dispatch($command);

            $io->success('Piłkarz zarejestrowany pomyślnie');

            return Command::SUCCESS;

        } catch (\Throwable $e) {
            $io->error(sprintf('Błąd podczas rejestracji: %s', $e->getMessage()));

            return Command::FAILURE;
        }
    }
}
