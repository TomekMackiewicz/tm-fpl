<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\UserInterface\Http\Controller;

use Fantasy\Fixtures\Application\Command\EditClub\EditClubCommand;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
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
final readonly class UpdateClubNameController
{
    public function __construct(
        private MessageBusInterface $commandBus,
        private LoggerInterface $logger,
    ) {
    }

    #[Route('/api/clubs/update-club-name', name: 'fpl_api_clubs_update_name', methods: ['PUT'])]
    #[OA\Tag(name: 'Club')]
    #[OA\Put(
        path: '/api/clubs/update-club-name',
        summary: 'Update club name'
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['clubId', 'newFullName', 'newShortName'],
            properties: [
                new OA\Property(property: 'clubId', description: 'Club id (UUID v7)', type: 'string', format: 'uuid', example: '018f61a1-3140-7fc0-8de6-0814bb6bf7c6'),
                new OA\Property(property: 'newFullName', type: 'string', example: 'Arsenal'),
                new OA\Property(property: 'newShortName', type: 'string', example: 'ARS'),
            ]
        )
    )]
    #[OA\Response(
        response: Response::HTTP_OK,
        description: 'Club name updated.',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Club name updated.'),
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
        description: 'Club not found.',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'error', type: 'string', example: 'Club not found.'),
            ],
            type: 'object'
        )
    )]
    public function __invoke(Request $request): JsonResponse
    {
        /**
         * @var array{
         *  clubId: string,
         *  newFullName: string,
         *  newShortName: string,
         * } $data
         */
        $data = json_decode($request->getContent(), true);

        try {
            $command = new EditClubCommand(
                id: Uuid::fromString($data['clubId']),
                fullName: $data['newFullName'],
                shortName: $data['newShortName'],
            );

            $this->commandBus->dispatch($command);

            return new JsonResponse([
                'message' => 'Club name updated.',
            ], Response::HTTP_OK);
        } catch (\Throwable $e) {
            $this->logger->critical(
                'ERROR during updating club name.', [
                    'reason' => $e->getPrevious()?->getMessage(),
                ]
            );

            if ($e->getPrevious() instanceof ClubNotFoundException) {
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
