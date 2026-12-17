<?php

declare(strict_types=1);

namespace Fantasy\Players\UserInterface\Http\Controller;

use Fantasy\Players\Application\Command\RegisterPlayer\RegisterPlayerCommand;
use Fantasy\Players\Domain\ValueObject\AvailabilityStatus;
use Fantasy\Players\Domain\ValueObject\PlayerName;
use Fantasy\Players\Domain\ValueObject\Position;
use Fantasy\Players\Domain\ValueObject\Price;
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

    #[Route('/api/players', name: 'fpl_api_players_register', methods: ['POST'])]
    #[OA\Tag(name: 'Player')]
    #[OA\Post(
        path: '/api/players',
        summary: 'Register new player'
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['firstName', 'lastName', 'positionCode', 'initialPrice', 'statusType', 'chanceOfPlaying'],
            properties: [
                new OA\Property(property: 'firstName', description: 'Player first name', type: 'string', example: 'Erling'),
                new OA\Property(property: 'lastName', description: 'Player last name', type: 'string', example: 'Haaland'),
                new OA\Property(property: 'positionCode', type: 'string', example: 'FWD', enum: ['GK', 'DEF', 'MID', 'FWD']),
                new OA\Property(property: 'initialPrice', description: 'Initial price', type: 'number', format: 'float', example: 14.0),
                new OA\Property(property: 'statusType', type: 'string', example: 'Available', enum: ['Available', 'Injured', 'Suspended']),
                new OA\Property(property: 'chanceOfPlaying', type: 'integer', example: 75, maximum: 100, minimum: 0),
                new OA\Property(property: 'displayName', description: 'Short display name', type: 'string', example: 'E. Halland', nullable: true),
                new OA\Property(property: 'clubId', description: 'Club id (UUID v7)', type: 'string', format: 'uuid', example: '018f61a1-3140-7fc0-8de6-0814bb6bf7c6', nullable: true),
                new OA\Property(property: 'expectedReturnGW', type: 'integer', example: 13, nullable: true),
                new OA\Property(property: 'description', type: 'string', nullable: true),
            ]
        )
    )]
    #[OA\Response(
        response: Response::HTTP_CREATED,
        description: 'Player successfully registered.',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Player successfully registered.'),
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
         *  firstName: string,
         *  lastName: string,
         *  positionCode: string,
         *  initialPrice: int,
         *  statusType: string,
         *  chanceOfPlaying: int,
         *  displayName: ?string,
         *  clubId: ?string,
         *  expectedReturnGW: ?int,
         *  description: ?string
         * } $data
         */
        $data = json_decode($request->getContent(), true);

        try {
            $command = new RegisterPlayerCommand(
                name: PlayerName::fromStrings($data['firstName'], $data['lastName']),
                position: Position::from($data['positionCode']),
                initialPrice: Price::fromInt($data['initialPrice']),
                availabilityStatus: AvailabilityStatus::custom(
                    $data['statusType'],
                    $data['chanceOfPlaying'],
                ),
                clubId: null !== $data['clubId'] ? Uuid::fromString($data['clubId']) : null,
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
