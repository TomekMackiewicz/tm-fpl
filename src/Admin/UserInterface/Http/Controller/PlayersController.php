<?php

declare(strict_types=1);

namespace Fantasy\Admin\UserInterface\Http\Controller;

use Fantasy\Admin\Application\Command\CreatePlayer\CreatePlayerCommand;
use Fantasy\Admin\Application\Command\DeletePlayer\DeletePlayerCommand;
use Fantasy\Admin\Application\Command\EditPlayer\EditPlayerCommand;
use Fantasy\Admin\Application\Query\GetAllClubs\GetAllClubsQuery;
use Fantasy\Admin\Application\Query\GetPlayer\GetPlayerQuery;
use Fantasy\Admin\Application\Query\GetPlayers\GetPlayersQuery;
use Fantasy\Admin\Domain\Dto\AdminPlayerDto;
use Fantasy\Admin\Infrastructure\Form\PlayerFormType;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

final class PlayersController extends AbstractController
{
    use HandleTrait;

    private const array ALLOWED_LIMITS = [3, 10, 25, 50, 100];

    public function __construct(
        private readonly MessageBusInterface $commandBus,
        private readonly MessageBusInterface $queryBus,
        private readonly LoggerInterface $logger,
    ) {
        $this->messageBus = $queryBus;
    }

    #[Route('/admin/players', name: 'fpl_admin_players_list', methods: ['GET'])]
    public function list(Request $request): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 5);
        if (!in_array($limit, self::ALLOWED_LIMITS, true)) {
            $limit = 10;
        }
        $filters = [];
        $filters['lastName'] = $request->query->get('lastName');
        $filters['position'] = $request->query->get('position');
        $filters['priceMin'] = null !== $request->query->get('priceMin') && '' !== $request->query->get('priceMin')
            ? (int) round((float) $request->query->get('priceMin') * 10)
            : null;
        $filters['priceMax'] = null !== $request->query->get('priceMax') && '' !== $request->query->get('priceMax')
            ? (int) round((float) $request->query->get('priceMax') * 10)
            : null;
        $filters['availability'] = $request->query->getString('availability');
        $filters['clubId'] = $request->query->getString('clubId');

        $paginatedPlayersList = $this->handle(new GetPlayersQuery($page, $limit, $filters));

        $clubs = $this->handle(new GetAllClubsQuery());

        return $this->render('admin/players/list.html.twig', [
            'paginated_players_list' => $paginatedPlayersList,
            'clubs' => $clubs,
            'allowed_limits' => self::ALLOWED_LIMITS,
        ]);
    }

    #[Route('/admin/player/new', name: 'fpl_admin_players_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $playerData = new AdminPlayerDto();
        $form = $this->createForm(PlayerFormType::class, $playerData);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->commandBus->dispatch(new CreatePlayerCommand($playerData));
            } catch (\Exception $e) {
                $this->logger->critical($e->getMessage());
                $this->addFlash('danger', 'Error updating player.');

                return $this->redirectToRoute('fpl_admin_players_new');
            }

            $this->addFlash('success', 'Player created.');

            return $this->redirectToRoute('fpl_admin_players_list');
        }

        return $this->render('admin/players/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/player/{id}/edit', name: 'fpl_admin_players_edit', methods: ['GET', 'POST'])]
    public function edit(string $id, Request $request): Response
    {
        /** @var AdminPlayerDto $playerData */
        $playerData = $this->handle(new GetPlayerQuery($id));
        $form = $this->createForm(PlayerFormType::class, $playerData);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->commandBus->dispatch(new EditPlayerCommand($playerData));
            } catch (\Exception $e) {
                $this->logger->critical($e->getMessage());
                $this->addFlash('danger', 'Error updating player.');

                return $this->redirectToRoute('fpl_admin_players_edit', ['id' => $id]);
            }

            $this->addFlash('success', 'Player updated.');

            return $this->redirectToRoute('fpl_admin_players_list');
        }

        return $this->render('admin/players/edit.html.twig', [
            'player' => $playerData,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/player/{id}/delete', name: 'fpl_admin_players_delete', methods: ['POST'])]
    public function delete(string $id, Request $request): RedirectResponse
    {
        // @phpstan-ignore-next-line
        if ($this->isCsrfTokenValid('delete'.$id, $request->getPayload()->get('_token'))) {
            try {
                $this->commandBus->dispatch(new DeletePlayerCommand($id));
            } catch (\Exception $e) {
                $this->logger->critical($e->getMessage());
                $this->addFlash('danger', 'Error deleteing player.');

                return $this->redirectToRoute('fpl_admin_players_list');
            }

            $this->addFlash('success', 'Player deleted.');
        } else {
            $this->addFlash('danger', 'Invalid CSRF token.');
        }

        return $this->redirectToRoute('fpl_admin_players_list');
    }
}
