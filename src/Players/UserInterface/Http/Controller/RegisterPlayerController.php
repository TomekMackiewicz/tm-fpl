<?php

declare(strict_types=1);

namespace Fantasy\Players\UserInterface\Http\Controller;

use Fantasy\Players\Application\Command\RegisterPlayer\RegisterPlayerCommand;
use OpenApi\Attributes as OA;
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
    #[OA\Post(
        path: '/api/players',
        summary: 'Register new player'
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['firstName', 'lastName', 'positionCode', 'initialPrice', 'clubId', 'availabilityStatus', 'chanceOfPlaying'],
            properties: [
                new OA\Property(property: 'firstName', type: 'string', description: 'Player first name', example: 'Erling'),
                new OA\Property(property: 'lastName', type: 'string', description: 'Player last name', example: 'Haaland'),
                new OA\Property(property: 'displayName', type: 'string', description: 'Short display name', example: 'E. Halland', nullable: true),
                new OA\Property(property: 'positionCode', type: 'string', enum: ['GK', 'DEF', 'MID', 'FWD'], example: 'FWD'),
                new OA\Property(property: 'initialPrice', type: 'number', format: 'float', description: 'Initial price', example: 14.0),
                new OA\Property(property: 'clubId', type: 'string', format: 'uuid', description: 'Club id (UUID v7)', example: '018f61a1-3140-7fc0-8de6-0814bb6bf7c6'),
                new OA\Property(property: 'availabilityStatus', type: 'string', enum: ['Available', 'Injured', 'Suspended'], example: 'Available'),
                new OA\Property(property: 'chanceOfPlaying', type: 'integer', minimum: 0, maximum: 100, example: 75),
            ]
        )
    )]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Player successfully registered.'
    )]
    #[OA\Response(
        response: Response::HTTP_BAD_REQUEST,
        description: 'Invalid payload.'
    )]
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
                'message' => 'Player successfully registered.',
            ], Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            $this->logger->critical(
                'ERROR during player registration.', [
                    'reason' => $e->getPrevious()?->getMessage(),
                ]
            );

            if ($e->getPrevious() instanceof \DomainException) {
                return new JsonResponse([
                    'error' => $e->getPrevious()->getMessage(),
                ], Response::HTTP_BAD_REQUEST);
            }

            return new JsonResponse([
                'error' => 'Internal server error.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
