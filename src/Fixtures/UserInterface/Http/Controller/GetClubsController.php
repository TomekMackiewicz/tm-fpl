<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\UserInterface\Http\Controller;

use Fantasy\Fixtures\Application\Dto\PaginatedClubListDto;
use Fantasy\Fixtures\Application\Query\GetClubList\GetClubListQuery;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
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
final class GetClubsController
{
    use HandleTrait;

    public function __construct(
        private readonly MessageBusInterface $queryBus,
        private readonly LoggerInterface $logger,
    ) {
        $this->messageBus = $queryBus;
    }

    #[Route('/api/clubs', name: 'fpl_api_clubs_clubs', methods: ['GET'])]
    #[OA\Tag(name: 'Club')]
    #[OA\Get(
        path: '/api/clubs',
        summary: 'Get clubs',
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
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Returns paginated list of clubs.',
                content: new OA\JsonContent(ref: new Model(type: PaginatedClubListDto::class))
            ),
            new OA\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'No club found.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'No club found.'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function __invoke(
        #[MapQueryParameter] int $limit = 10,
        #[MapQueryParameter] int $page = 1,
    ): JsonResponse {
        try {
            /** @var PaginatedClubListDto $clubs */
            $clubs = $this->handle(new GetClubListQuery($page, $limit));

            return new JsonResponse($clubs, Response::HTTP_OK);
        } catch (\Throwable $e) {
            $this->logger->critical(
                'ERROR during fetching club.', [
                    'reason' => $e->getPrevious()?->getMessage(),
                ]
            );

            if ($e->getPrevious() instanceof ClubNotFoundException) {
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
