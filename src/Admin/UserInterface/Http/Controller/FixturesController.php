<?php

declare(strict_types=1);

namespace Fantasy\Admin\UserInterface\Http\Controller;

use Fantasy\Admin\Application\Query\GetFixtures\GetFixturesQuery;
// use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
// use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

final class FixturesController extends AbstractController
{
    use HandleTrait;

    private const array ALLOWED_LIMITS = [3, 10, 25, 50, 100];

    public function __construct(
        // private readonly MessageBusInterface $commandBus,
        private readonly MessageBusInterface $queryBus,
        // private readonly LoggerInterface $logger,
    ) {
        $this->messageBus = $queryBus;
    }

    #[Route('/admin/fixtures', name: 'fpl_admin_fixtures_list', methods: ['GET'])]
    public function list(Request $request): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 5);
        if (!in_array($limit, self::ALLOWED_LIMITS, true)) {
            $limit = 10;
        }

        $paginatedFixturesList = $this->handle(new GetFixturesQuery($page, $limit));

        return $this->render('admin/fixtures/list.html.twig', [
            'paginated_fixtures_list' => $paginatedFixturesList,
            'allowed_limits' => self::ALLOWED_LIMITS,
        ]);
    }
}
