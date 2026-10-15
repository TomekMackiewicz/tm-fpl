<?php

declare(strict_types=1);

namespace Fantasy\Admin\UserInterface\Http\Controller;

use Fantasy\Admin\Application\Command\CreateClub\CreateClubCommand;
use Fantasy\Admin\Application\Command\DeleteClub\DeleteClubCommand;
use Fantasy\Admin\Application\Command\EditClub\EditClubCommand;
use Fantasy\Admin\Application\Query\GetClub\GetClubQuery;
use Fantasy\Admin\Application\Query\GetClubs\GetClubsQuery;
use Fantasy\Admin\Domain\Dto\AdminClubDto;
use Fantasy\Admin\Infrastructure\Form\ClubFormType;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\HandleTrait;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;

final class ClubsController extends AbstractController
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

    #[Route('/admin/clubs', name: 'fpl_admin_clubs_list', methods: ['GET'])]
    public function list(Request $request): Response
    {
        $page = $request->query->getInt('page', 1);
        $limit = $request->query->getInt('limit', 5);
        if (!in_array($limit, self::ALLOWED_LIMITS, true)) {
            $limit = 10;
        }

        $paginatedClubsList = $this->handle(new GetClubsQuery($page, $limit));

        return $this->render('admin/clubs/list.html.twig', [
            'paginated_clubs_list' => $paginatedClubsList,
            'allowed_limits' => self::ALLOWED_LIMITS,
        ]);
    }

    #[Route('/admin/club/new', name: 'fpl_admin_clubs_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $clubData = new AdminClubDto();
        $form = $this->createForm(ClubFormType::class, $clubData);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->commandBus->dispatch(new CreateClubCommand($clubData));
            } catch (\Exception $e) {
                $this->logger->critical($e->getMessage());
                $this->addFlash('danger', 'Error updating club.');

                return $this->redirectToRoute('fpl_admin_clubs_new');
            }

            $this->addFlash('success', 'Club created.');

            return $this->redirectToRoute('fpl_admin_clubs_list');
        }

        return $this->render('admin/clubs/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/club/{id}/edit', name: 'fpl_admin_clubs_edit', methods: ['GET', 'POST'])]
    public function edit(string $id, Request $request): Response
    {
        /** @var AdminClubDto $clubData */
        $clubData = $this->handle(new GetClubQuery($id));
        $form = $this->createForm(ClubFormType::class, $clubData);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->commandBus->dispatch(new EditClubCommand($clubData));
            } catch (\Exception $e) {
                $this->logger->critical($e->getMessage());
                $this->addFlash('danger', 'Error updating club.');

                return $this->redirectToRoute('fpl_admin_clubs_edit', ['id' => $id]);
            }

            $this->addFlash('success', 'Club updated.');

            return $this->redirectToRoute('fpl_admin_clubs_list');
        }

        return $this->render('admin/clubs/edit.html.twig', [
            'club' => $clubData,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/club/{id}/delete', name: 'fpl_admin_clubs_delete', methods: ['POST'])]
    public function delete(string $id, Request $request): RedirectResponse
    {
        // @phpstan-ignore-next-line
        if ($this->isCsrfTokenValid('delete'.$id, $request->getPayload()->get('_token'))) {
            try {
                $this->commandBus->dispatch(new DeleteClubCommand($id));
            } catch (\Exception $e) {
                $this->logger->critical($e->getMessage());
                $this->addFlash('danger', 'Error deleteing club.');

                return $this->redirectToRoute('fpl_admin_clubs_list');
            }

            $this->addFlash('success', 'Club deleted.');
        } else {
            $this->addFlash('danger', 'Invalid CSRF token.');
        }

        return $this->redirectToRoute('fpl_admin_clubs_list');
    }
}
