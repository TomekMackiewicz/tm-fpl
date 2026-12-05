<?php

declare(strict_types=1);

namespace Fantasy\Players\UserInterface\Http\Controller;

use Fantasy\Players\Application\Dto\PaginatedPlayerListDto;
use Fantasy\Players\Application\Query\GetPlayerList\GetPlayerListQuery;
use Fantasy\Players\Domain\Exception\PlayerNotFoundException;
use Nelmio\ApiDocBundle\Attribute\Model;
use OpenApi\Attributes as OA;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
final class GetPlayersController
{
    use HandleTrait;

    public function __construct(
        private readonly MessageBusInterface $queryBus,
        private readonly LoggerInterface $logger,
    ) {
        $this->messageBus = $queryBus;
    }

    #[Route('/api/players', name: 'fpl_api_players_players', methods: ['GET'])]
    #[OA\Tag(name: 'Player')]
    #[OA\Get(
        path: '/api/players',
        summary: 'Get players',
        parameters: [
            new OA\Parameter(
                name: 'page',
                description: 'Page number',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1, default: 1, minimum: 1)
            ),
            new OA\Parameter(
                name: 'limit',
                description: 'Number of items per page',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 10, default: 10, maximum: 100, minimum: 1)
            ),
            new OA\Parameter(
                name: 'lastName',
                description: 'Filter by player last name (partial match)',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'Saka')
            ),
            new OA\Parameter(
                name: 'position',
                description: 'Filter by player position',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string', example: 'MID', enum: ['GK', 'DEF', 'MID', 'FWD'])
            ),
            new OA\Parameter(
                name: 'priceMin',
                description: 'Minimum player price in tenths (e.g. 50 = 5.0)',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 45, minimum: 0)
            ),
            new OA\Parameter(
                name: 'priceMax',
                description: 'Maximum player price in tenths (e.g. 120 = 12.0)',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 120, minimum: 0)
            ),
            new OA\Parameter(
                name: 'availability',
                description: 'Filter by availability status',
                in: 'query',
                required: false,
                schema: new OA\Schema(
                    type: 'string',
                    example: 'AVAILABLE',
                    enum: ['AVAILABLE', 'DOUBTFUL', 'INJURED', 'SUSPENDED', 'LEFT_LEAGUE', 'LOANED_OUT', 'LACK_OF_FITNESS', 'INTERNATIONAL_DUTY', 'PERSONAL_REASONS', 'DISCIPLINED']
                )
            ),
            new OA\Parameter(
                name: 'clubId',
                description: 'Filter by club UUID',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'string', format: 'uuid', example: '01a15adb-97dd-7040-818c-21a38f6029b9')
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Returns paginated list of players.',
                content: new OA\JsonContent(ref: new Model(type: PaginatedPlayerListDto::class))
            ),
            new OA\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'No player found.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'No player found.'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function __invoke(
        #[MapQueryParameter] int $limit = 10,
        #[MapQueryParameter] int $page = 1,
        #[MapQueryParameter] ?string $lastName = null,
        #[MapQueryParameter] ?string $position = null,
        #[MapQueryParameter] ?string $priceMin = null,
        #[MapQueryParameter] ?string $priceMax = null,
        #[MapQueryParameter] ?string $availability = null,
        #[MapQueryParameter] ?string $clubId = null,
    ): JsonResponse {
        $filters = array_filter([
            'lastName' => $lastName,
            'position' => $position,
            'priceMin' => (null !== $priceMin && '' !== $priceMin) ? (int) $priceMin : null,
            'priceMax' => (null !== $priceMax && '' !== $priceMax) ? (int) $priceMax : null,
            'availability' => $availability,
            'clubId' => $clubId,
        ], static fn (mixed $value): bool => null !== $value && '' !== $value);

        try {
            /** @var PaginatedPlayerListDto $players */
            $players = $this->handle(new GetPlayerListQuery($page, $limit, $filters));

            return new JsonResponse($players, Response::HTTP_OK);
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
