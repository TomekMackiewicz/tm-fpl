<?php

declare(strict_types=1);

namespace Fantasy\Admin\UserInterface\Http\Controller;

use Fantasy\Admin\Application\Command\CreateFixture\CreateFixtureCommand;
use Fantasy\Admin\Application\Command\EditFixture\EditFixtureCommand;
use Fantasy\Admin\Application\Query\GetFixture\GetFixtureQuery;
use Fantasy\Admin\Application\Query\GetFixtures\GetFixturesQuery;
use Fantasy\Admin\Domain\Dto\AdminFixtureDto;
use Fantasy\Admin\Infrastructure\Form\FixtureFormType;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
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
        private readonly MessageBusInterface $commandBus,
        private readonly MessageBusInterface $queryBus,
        private readonly LoggerInterface $logger,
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

    #[Route('/admin/fixture/new', name: 'fpl_admin_fixtures_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $fixtureData = new AdminFixtureDto();
        $form = $this->createForm(FixtureFormType::class, $fixtureData);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->commandBus->dispatch(new CreateFixtureCommand($fixtureData));
            } catch (\Exception $e) {
                $this->logger->critical($e->getMessage());
                $this->addFlash('danger', 'Error creating fixture.');

                return $this->redirectToRoute('fpl_admin_fixtures_new');
            }

            $this->addFlash('success', 'Fixture created.');

            return $this->redirectToRoute('fpl_admin_fixtures_list');
        }

        return $this->render('admin/fixtures/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/fixture/{id}/edit', name: 'fpl_admin_fixtures_edit', methods: ['GET', 'POST'])]
    public function edit(string $id, Request $request): Response
    {
        /** @var AdminFixtureDto $fixtureData */
        $fixtureData = $this->handle(new GetFixtureQuery($id));
        $form = $this->createForm(FixtureFormType::class, $fixtureData);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->commandBus->dispatch(new EditFixtureCommand($fixtureData));
            } catch (\Exception $e) {
                $this->logger->critical($e->getMessage());
                $this->addFlash('danger', 'Error updating fixture.');

                return $this->redirectToRoute('fpl_admin_fixtures_edit', ['id' => $id]);
            }

            $this->addFlash('success', 'Fixture updated.');

            return $this->redirectToRoute('fpl_admin_fixtures_list');
        }

        return $this->render('admin/fixtures/edit.html.twig', [
            'club' => $fixtureData,
            'form' => $form->createView(),
        ]);
    }
}
