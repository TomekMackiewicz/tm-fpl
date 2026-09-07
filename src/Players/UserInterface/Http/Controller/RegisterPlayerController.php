<?php

declare(strict_types=1);

namespace Fantasy\Players\UserInterface\Http\Controller;

use Fantasy\Players\Application\Command\RegisterPlayer\RegisterPlayerCommand;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\Uuid;

#[AsController]
final readonly class RegisterPlayerController
{
    public function __construct(
        private MessageBusInterface $commandBus,
        private LoggerInterface $logger,
    ) {
    }

    #[Route('/api/players', name: 'api_players_register', methods: ['POST'])]
    public function __invoke(Request $request): JsonResponse
    {
        /**
         * @var array{
         *  firstName: string,
         *  lastName: string,
         *  displayName: string,
         *  positionCode: string,
         *  initialPrice: float,
         *  clubId: string,
         *  availabilityStatus: string,
         *  chanceOfPlaying: int
         * } $data
         */
        $data = json_decode($request->getContent(), true);

        try {
            $command = new RegisterPlayerCommand(
                firstName: $data['firstName'],
                lastName: $data['lastName'],
                displayName: $data['displayName'],
                positionCode: $data['positionCode'],
                initialPrice: (float) $data['initialPrice'],
                clubId: Uuid::fromString($data['clubId']),
                availabilityStatus: $data['availabilityStatus'],
                chanceOfPlaying: (int) $data['chanceOfPlaying'],
            );

            $this->commandBus->dispatch($command);

            return new JsonResponse([
                'message' => 'Player successfully registered.'
            ], Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            $this->logger->critical(
                'ERROR during player registration.', [
                    'reason' => $e->getPrevious()?->getMessage()
                ]
            );

            return new JsonResponse([
                'error' => 'Internal server error.'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
