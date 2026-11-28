<?php

declare(strict_types=1);

namespace Fantasy\Players\UserInterface\Http\Controller;

use Fantasy\Players\Application\Command\UpdatePlayerAvailabilityStatus\UpdatePlayerAvailabilityStatusCommand;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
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
final readonly class UpdatePlayerAvailabilityStatusController
{
    public function __construct(
        private MessageBusInterface $commandBus,
        private LoggerInterface $logger,
    ) {
    }

    #[Route('/api/players/update-availability-status', name: 'fpl_api_players_update_availability_status', methods: ['PUT'])]
    #[OA\Tag(name: 'Player')]
    #[OA\Put(
        path: '/api/players/update-availability-status',
        summary: 'Update player availability status'
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['playerId', 'statusType', 'chanceOfPlayingPercentage'],
            properties: [
                new OA\Property(property: 'playerId', description: 'Player id (UUID v7)', type: 'string', format: 'uuid', example: '018f61a1-3140-7fc0-8de6-0814bb6bf7c6'),
                new OA\Property(property: 'statusType', type: 'string', example: 'Available', enum: ['Available', 'Injured', 'Suspended']),
                new OA\Property(property: 'chanceOfPlaying', type: 'integer', example: 75, maximum: 100, minimum: 0),
                new OA\Property(property: 'expectedReturnGW', type: 'integer', example: 13),
                new OA\Property(property: 'description', type: 'string'),
            ]
        )
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Player availability status updated.',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Player availability status updated.'),
            ],
            type: 'object'
        )
    )]
    #[OA\Response(
        response: Response::HTTP_BAD_REQUEST,
        description: 'Invalid payload.',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Invalid payload.'),
            ],
            type: 'object'
        )
    )]
    #[OA\Response(
        response: Response::HTTP_NOT_FOUND,
        description: 'Player not found.',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Player not found.'),
            ],
            type: 'object'
        )
    )]
    public function __invoke(Request $request): JsonResponse
    {
        /**
         * @var array{
         *  playerId: string,
         *  statusType: string,
         *  chanceOfPlaying: int,
         *  expectedReturnGW: ?int,
         *  description: ?string
         * } $data
         */
        $data = json_decode($request->getContent(), true);

        try {
            $command = new UpdatePlayerAvailabilityStatusCommand(
                playerId: Uuid::fromString($data['playerId']),
                statusType: $data['statusType'],
                chanceOfPlaying: $data['chanceOfPlaying'],
                expectedReturnGW: $data['expectedReturnGW'],
                description: $data['description'],
            );

            $this->commandBus->dispatch($command);

            return new JsonResponse([
                'message' => 'Player availability status updated.',
            ], Response::HTTP_OK);
        } catch (\Throwable $e) {
            $this->logger->critical(
                'ERROR during updating player availability status.', [
                    'reason' => $e->getPrevious()?->getMessage(),
                ]
            );

            if ($e->getPrevious() instanceof PlayerNotFoundException) {
                return new JsonResponse([
                    'error' => $e->getPrevious()->getMessage(),
                ], Response::HTTP_NOT_FOUND);
            }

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
