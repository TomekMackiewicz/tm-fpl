<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\UserInterface\Http\Controller;

use Fantasy\Fixtures\Application\Command\DeleteClub\DeleteClubCommand;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
use OpenApi\Attributes as OA;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Uid\Uuid;

#[AsController]
final readonly class DeleteClubController
{
    public function __construct(
        private MessageBusInterface $commandBus,
        private LoggerInterface $logger,
    ) {
    }

    #[Route('/api/clubs/{id}', name: 'fpl_api_clubs_delete', methods: ['DELETE'])]
    #[OA\Tag(name: 'Club')]
    #[OA\Delete(
        path: '/api/clubs/{id}',
        summary: 'Delete club'
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Club deleted.',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Club deleted.'),
            ],
            type: 'object'
        )
    )]
    #[OA\Response(
        response: Response::HTTP_NOT_FOUND,
        description: 'Club not found.',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Club not found.'),
            ],
            type: 'object'
        )
    )]
    public function __invoke(string $id): JsonResponse
    {
        try {
            $command = new DeleteClubCommand(
                clubId: Uuid::fromString($id),
            );

            $this->commandBus->dispatch($command);

            return new JsonResponse([
                'message' => 'Club deleted.',
            ], Response::HTTP_OK);
        } catch (\Throwable $e) {
            $this->logger->critical(
                'ERROR during deleting club.', [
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
