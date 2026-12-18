<?php

declare(strict_types=1);

namespace Fantasy\Admin\UserInterface\Http\Controller;

use Psr\Cache\CacheItemPoolInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdminController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'fpl_admin_dashboard', methods: ['GET'])]
    public function dashboard(CacheItemPoolInterface $cache): Response
    {
        $item = $cache->getItem('admin_fixture_alerts');
        $alerts = $item->isHit() ? $item->get() : [];

        return $this->render('admin/dashboard.html.twig', [
            'alerts' => $alerts,
        ]);
    }
}
