<?php

declare(strict_types=1);

namespace Fantasy\Players\UserInterface\Http\Controller;

use Fantasy\Players\Application\Command\UpdatePlayerPrice\UpdatePlayerPriceCommand;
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
final readonly class UpdatePlayerPriceController
{
    public function __construct(
        private MessageBusInterface $commandBus,
        private LoggerInterface $logger,
    ) {
    }

    #[Route('/api/players/update-price', name: 'fpl_api_players_update_price', methods: ['PUT'])]
    #[OA\Tag(name: 'Player')]
    #[OA\Put(
        path: '/api/players/update-price',
        summary: 'Update player price'
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['playerId', 'newPrice'],
            properties: [
                new OA\Property(property: 'playerId', description: 'Player id (UUID v7)', type: 'string', format: 'uuid', example: '018f61a1-3140-7fc0-8de6-0814bb6bf7c6'),
                new OA\Property(property: 'newPrice', type: 'float', example: 6.5, maximum: 15.0, minimum: 3.5),
            ]
        )
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Player price updated.',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Player price updated.'),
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
         *  newPrice: float,
         * } $data
         */
        $data = json_decode($request->getContent(), true);

        try {
            $command = new UpdatePlayerPriceCommand(
                playerId: Uuid::fromString($data['playerId']),
                newPrice: $data['newPrice'],
            );

            $this->commandBus->dispatch($command);

            return new JsonResponse([
                'message' => 'Player price updated.',
            ], Response::HTTP_OK);
        } catch (\Throwable $e) {
            $this->logger->critical(
                'ERROR during updating player price.', [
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
