<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\UserInterface\Http\Controller;

use Fantasy\Fixtures\Application\Dto\ClubDto;
use Fantasy\Fixtures\Application\Query\GetClub\GetClubQuery;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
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
final class GetClubController
{
    use HandleTrait;

    public function __construct(
        private readonly MessageBusInterface $queryBus,
        private readonly LoggerInterface $logger,
    ) {
        $this->messageBus = $queryBus;
    }

    #[Route('/api/clubs/{id}', name: 'fpl_api_clubs_club', methods: ['GET'])]
    #[OA\Tag(name: 'Club')]
    #[OA\Get(
        path: '/api/clubs/{id}',
        summary: 'Get club',
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Club UUID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: Response::HTTP_OK,
                description: 'Returns club details.',
                content: new OA\JsonContent(ref: new Model(type: ClubDto::class))
            ),
            new OA\Response(
                response: Response::HTTP_NOT_FOUND,
                description: 'Club not found.',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'error', type: 'string', example: 'Club not found.'),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function __invoke(string $id): JsonResponse
    {
        try {
            /** @var ClubDto $club */
            $club = $this->handle(new GetClubQuery(Uuid::fromString($id)));

            return new JsonResponse($club, Response::HTTP_OK);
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
