<?php

declare(strict_types=1);

namespace Fantasy\Players\UserInterface\Http\Controller;

use Fantasy\Players\Application\Dto\PlayerDto;
use Fantasy\Players\Application\Query\GetPlayer\GetPlayerQuery;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\Uuid;

#[AsController]
final class GetPlayerController
{
    use HandleTrait;

    public function __construct(
        private readonly MessageBusInterface $queryBus,
        private readonly LoggerInterface $logger,
    ) {
        $this->messageBus = $queryBus;
    }

    #[Route('/api/players/{id}', name: 'fpl_api_players_player', methods: ['GET'])]
    #[OA\Tag(name: 'Player')]
    #[OA\Get(
        path: '/api/players/{id}',
        summary: 'Get player',
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Player UUID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Returns player details.',
                content: new OA\JsonContent(ref: new Model(type: PlayerDto::class))
            ),
            new OA\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Player not found.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Player not found.'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function __invoke(string $id): JsonResponse
    {
        try {
            /** @var PlayerDto $player */
            $player = $this->handle(new GetPlayerQuery(Uuid::fromString($id)));

            return new JsonResponse($player, Response::HTTP_OK);
        } catch (\Throwable $e) {
            $this->logger->critical(
                'ERROR during fetching player.', [
                    'reason' => $e->getPrevious()?->getMessage(),
                ]
            );

            if ($e->getPrevious() instanceof PlayerNotFoundException) {
                return new JsonResponse([
                    'error' => $e->getPrevious()->getMessage(),
                ], Response::HTTP_NOT_FOUND);
            }

            return new JsonResponse([
                'error' => 'Internal server error.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
