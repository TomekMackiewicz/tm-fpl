<?php

declare(strict_types=1);

namespace Fantasy\Admin\UserInterface\Http\Controller;

use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PlayersController extends AbstractController
{
    public function __construct(
        private readonly AdminPlayerProviderInterface $playerProvider,
    ) {
    }

    #[Route('/admin/players', name: 'fpl_admin_players', methods: ['GET'])]
    public function index(): Response
    {
        $players = $this->playerProvider->getAllPlayers();

        return $this->render('admin/players.html.twig', ['players' => $players]);
    }
}
