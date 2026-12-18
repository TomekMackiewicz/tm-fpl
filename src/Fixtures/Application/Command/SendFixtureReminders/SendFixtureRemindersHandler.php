<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Application\Command\SendFixtureReminders;

use Fantasy\Fixtures\Domain\Repository\FixtureRepositoryInterface;
use Psr\Cache\CacheItemPoolInterface;
use Psr\Clock\ClockInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class SendFixtureRemindersHandler
{
    public function __construct(
        private FixtureRepositoryInterface $fixtureRepository,
        private CacheItemPoolInterface $cache,
        private ClockInterface $clock,
    ) {
    }

    public function __invoke(SendFixtureRemindersCommand $command): void
    {
        $now = $this->clock->now();
        $alerts = [];

        foreach ($this->fixtureRepository->findScheduledFixturesToStart($now) as $fixture) {
            $alerts[] = [
                'type' => 'warning',
                'fixtureId' => $fixture->getId()->toString(),
                'message' => sprintf(
                    'Game (ID: %s, start: %s) already started — change status to LIVE.',
                    $fixture->getId()->toString(),
                    $fixture->getMAtchDate()->format('d.m H:i'),
                ),
            ];
        }

        $finishThreshold = $now->modify('-105 minutes');
        foreach ($this->fixtureRepository->findLiveFixturesToFinish($finishThreshold) as $fixture) {
            $alerts[] = [
                'type' => 'danger',
                'fixtureId' => $fixture->getId()->toString(),
                'message' => sprintf(
                    'Game (ID: %s, start: %s) ended — change status to FINISHED, set score and players statistics.',
                    $fixture->getId()->toString(),
                    $fixture->getMAtchDate()->format('d.m H:i'),
                ),
            ];
        }

        $item = $this->cache->getItem('admin_fixture_alerts');
        $item->set($alerts);
        $this->cache->save($item);
    }
}
