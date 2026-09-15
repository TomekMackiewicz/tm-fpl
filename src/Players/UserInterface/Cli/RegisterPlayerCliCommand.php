<?php

declare(strict_types=1);

namespace Fantasy\Players\UserInterface\Cli;

use Fantasy\Players\Application\Command\RegisterPlayer\RegisterPlayerCommand as ApplicationRegisterPlayerCommand;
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
    description: 'Register new player. Example: bin/console fantasy:player:register Erling Haaland 01a0635a-6774-75de-a559-23e47fe5589f FWD 15 Available 100 12 Desc'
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
            ->addArgument('clubId', InputArgument::REQUIRED)
            ->addArgument('position', InputArgument::REQUIRED)
            ->addArgument('price', InputArgument::REQUIRED)
            ->addArgument('statusType', InputArgument::REQUIRED)
            ->addArgument('chanceOfPlaying', InputArgument::REQUIRED)
            ->addArgument('expectedReturnGW')
            ->addArgument('description');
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
        /** @var string $statusType */
        $statusType = $input->getArgument('statusType');
        /** @var int $chanceOfPlaying */
        $chanceOfPlaying = $input->getArgument('chanceOfPlaying');
        /** @var int $expectedReturnGW */
        $expectedReturnGW = $input->getArgument('expectedReturnGW');
        /** @var string $description */
        $description = $input->getArgument('description');

        try {
            $command = new ApplicationRegisterPlayerCommand(
                firstName: $firstName,
                lastName: $lastName,
                displayName: null, // Optional
                positionCode: $positionCode,
                initialPrice: (float) $initialPrice,
                clubId: Uuid::fromString($clubId),
                statusType: $statusType,
                chanceOfPlaying: $chanceOfPlaying,
                expectedReturnGW: $expectedReturnGW, // Optional
                description: $description, // Optional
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
