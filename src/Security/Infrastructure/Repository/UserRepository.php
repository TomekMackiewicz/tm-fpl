<?php

declare(strict_types=1);

namespace Fantasy\Security\Infrastructure\Repository;

use Fantasy\Security\Domain\Repository\UserRepositoryInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

final readonly class UserRepository implements UserRepositoryInterface, PasswordUpgraderInterface
{
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
    }
}
