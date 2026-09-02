<?php

declare(strict_types=1);

namespace Fpl\Players\UserInterface\Cli;

use Fpl\Players\Application\Command\RegisterPlayer\RegisterPlayerCommand AS ApplicationRegisterPlayerCommand;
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
    description: 'Rejestruje nowego piłkarza.'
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
            ->addArgument('firstName', InputArgument::REQUIRED, 'Imię piłkarza')
            ->addArgument('lastName', InputArgument::REQUIRED, 'Nazwisko piłkarza')
            ->addArgument('clubId', InputArgument::REQUIRED, 'ID Klubu')
            ->addArgument('position', InputArgument::REQUIRED, 'Pozycja (GK, DEF, MID, FWD)')
            ->addArgument('price', InputArgument::REQUIRED, 'Cena początkowa (np. 5.5)');
            // TODO - availability status?
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        
        // Generujemy nowe ID dla piłkarza na poziomie wejścia do systemu
        //$playerId = Uuid::v7()->toRfc4122();

        try {
            // Tworzymy DTO aplikacji (Command)
            $command = new ApplicationRegisterPlayerCommand(
                //id: $playerId,
                firstName: $input->getArgument('firstName'),
                lastName: $input->getArgument('lastName'),
                displayName: null, // Optional
                positionCode: $input->getArgument('position'),
                clubId: Uuid::v7($input->getArgument('clubId')),
                initialPrice: (float) $input->getArgument('price')
            );

            // Wysyłamy na szynę komend aplikacji
            $this->commandBus->dispatch($command);

            $io->success('Piłkarz zarejestrowany pomyślnie');
            return Command::SUCCESS;

        } catch (\Throwable $e) {
            $io->error(sprintf('Błąd podczas rejestracji: %s', $e->getMessage()));
            return Command::FAILURE;
        }
    }
}
