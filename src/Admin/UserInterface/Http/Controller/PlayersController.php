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
    public function __construct(
        private readonly AdminPlayerProviderInterface $playerProvider,
    ) {
    }

    #[Route('/admin/players', name: 'fpl_admin_players', methods: ['GET'])]
    public function list(Request $request): Response
    {
        $page = $request->query->getInt('page', 1);
        $paginatedPlayersList = $this->playerProvider->getListForAdminPanel($page);

        return $this->render('admin/players.html.twig', ['paginatedPlayersList' => $paginatedPlayersList]);
    }
}
