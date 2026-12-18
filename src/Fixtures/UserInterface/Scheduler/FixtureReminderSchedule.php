<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\UserInterface\Scheduler;

use Fantasy\Fixtures\Application\Command\SendFixtureReminders\SendFixtureRemindersCommand;
use Symfony\Component\Scheduler\Attribute\AsSchedule;
use Symfony\Component\Scheduler\RecurringMessage;
use Symfony\Component\Scheduler\Schedule;
use Symfony\Component\Scheduler\ScheduleProviderInterface;
use Symfony\Contracts\Cache\CacheInterface;

#[AsSchedule('fixtures')]
final readonly class FixtureReminderSchedule implements ScheduleProviderInterface
{
    public function __construct(
        private CacheInterface $cache,
    ) {
    }

    public function getSchedule(): Schedule
    {
        return new Schedule()
            ->add(
                RecurringMessage::every('10 seconds', new SendFixtureRemindersCommand()),
            )
            ->stateful($this->cache)
            ->processOnlyLastMissedRun(true);
    }
}
