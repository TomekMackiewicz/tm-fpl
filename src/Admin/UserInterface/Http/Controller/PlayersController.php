<?php

declare(strict_types=1);

namespace Fantasy\Admin\UserInterface\Http\Controller;

use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PlayersController extends AbstractController
{
    private const array ALLOWED_LIMITS = [3, 10, 25, 50, 100];

    public function __construct(
        private readonly AdminPlayerProviderInterface $playerProvider,
    ) {
    }

    #[Route('/admin/players', name: 'fpl_admin_players', methods: ['GET'])]
    public function list(Request $request): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 5);
        if (!in_array($limit, self::ALLOWED_LIMITS, true)) {
            $limit = 10;
        }
        $paginatedPlayersList = $this->playerProvider->getListForAdminPanel($page, $limit);

        return $this->render('admin/players.html.twig', [
            'paginated_players_list' => $paginatedPlayersList,
            'allowed_limits' => self::ALLOWED_LIMITS,
        ]);
    }
}
