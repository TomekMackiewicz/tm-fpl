<?php

declare(strict_types=1);

namespace Fantasy\Admin\UserInterface\Http\Controller;

use Fantasy\Admin\Domain\Port\AdminPlayerProviderInterface;
use Fantasy\Admin\Infrastructure\Adapter\PlayersModuleAdapter;
use Fantasy\Admin\Infrastructure\Form\PlayerFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

final class PlayersController extends AbstractController
{
    private const array ALLOWED_LIMITS = [3, 10, 25, 50, 100];

    public function __construct(
        private readonly AdminPlayerProviderInterface $playerProvider,
        private readonly PlayersModuleAdapter $playerAdapter,
        // private readonly MessageBusInterface $commandBus,
    ) {
    }

    #[Route('/admin/players', name: 'fpl_admin_players_list', methods: ['GET'])]
    public function list(Request $request): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 5);
        if (!in_array($limit, self::ALLOWED_LIMITS, true)) {
            $limit = 10;
        }
        $paginatedPlayersList = $this->playerProvider->getListForAdminPanel($page, $limit);

        return $this->render('admin/players/list.html.twig', [
            'paginated_players_list' => $paginatedPlayersList,
            'allowed_limits' => self::ALLOWED_LIMITS,
        ]);
    }

    #[Route('/admin/player/{id}/edit', name: 'fpl_admin_players_edit', methods: ['GET', 'POST'])]
    public function edit(string $id, Request $request): Response
    {
        $playerData = $this->playerAdapter->getPlayerForAdminPanel($id);
        $form = $this->createForm(PlayerFormType::class, $playerData);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // $this->commandBus->dispatch($command);
            // Moduł Player przechwytuje komendę - robi save
            // Ta komenda trafia do Adaptera ACL, który znajduje się w module Player (w warstwie Infrastructure).
            // Commandem jest to przekazywane do warstwy aplikacji m Player

            $this->addFlash('success', 'Dane gracza zostały zaktualizowane.');

            return $this->redirectToRoute('fpl_admin_players_list');
        }

        return $this->render('admin/players/edit.html.twig', [
            'player' => $playerData,
            'form' => $form->createView(),
        ]);
    }
}
