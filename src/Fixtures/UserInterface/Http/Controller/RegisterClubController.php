<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\UserInterface\Http\Controller;

use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Fantasy\Fixtures\Application\Command\RegisterClub\RegisterClubCommand;
use OpenApi\Attributes as OA;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

#[AsController]
final readonly class RegisterClubController
{
    public function __construct(
        private MessageBusInterface $commandBus,
        private LoggerInterface $logger,
    ) {
    }

    #[Route('/api/clubs', name: 'fpl_api_clubs_register', methods: ['POST'])]
    #[OA\Tag(name: 'Club')]
    #[OA\Post(
        path: '/api/clubs',
        summary: 'Register new club'
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['fullName', 'shortName'],
            properties: [
                new OA\Property(property: 'fullName', description: 'Club full name', type: 'string', example: 'Arsenal'),
                new OA\Property(property: 'shortName', description: 'Club short name', type: 'string', example: 'ARS'),
            ]
        )
    )]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Club successfully registered.',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Club successfully registered.'),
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
    public function __invoke(Request $request): JsonResponse
    {
        /**
         * @var array{
         *  fullName: string,
         *  shortName: string
         * } $data
         */
        $data = json_decode($request->getContent(), true);

        try {
            $command = new RegisterClubCommand(
                fullName: $data['fullName'],
                shortName: $data['shortName'],
            );

            $this->commandBus->dispatch($command);

            return new JsonResponse([
                'message' => 'Club successfully registered.',
            ], Response::HTTP_CREATED);
        } catch (\Throwable $e) {
            $this->logger->critical(
                'ERROR during club registration.', [
                    'reason' => $e->getPrevious()?->getMessage(),
                ]
            );

            if ($e->getPrevious() instanceof UniqueConstraintViolationException) {
                return new JsonResponse([
                    'error' => 'club.registration.already_exists',
                ], Response::HTTP_BAD_REQUEST);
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
