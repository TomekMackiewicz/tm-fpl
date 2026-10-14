<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Infrastructure\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Fantasy\Fixtures\Domain\Aggregate\Club;
use Fantasy\Fixtures\Domain\Exception\ClubNotFoundException;
use Fantasy\Fixtures\Domain\Repository\ClubRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final readonly class ClubRepository implements ClubRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function get(Uuid $id): Club
    {
        $club = $this->entityManager->find(Club::class, $id);

        if (!$club instanceof Club) {
            throw ClubNotFoundException::forId($id);
        }

        return $club;
    }

    /**
     * @return array<int, array{
     *  id: string,
     *  full_name: string,
     *  short_name: string,
     * }>
     */
    public function getListForAdminPanel(int $page, int $limit): array
    {
        $offset = ($page - 1) * $limit;

        // @phpstan-ignore-next-line
        return $this->entityManager->getConnection()->fetchAllAssociative(
            'SELECT
                id,
                full_name,
                short_name
            FROM clubs
            LIMIT :limit OFFSET :offset',
            [
                'limit' => $limit,
                'offset' => $offset,
            ],
            [
                'limit' => \Doctrine\DBAL\ParameterType::INTEGER,
                'offset' => \Doctrine\DBAL\ParameterType::INTEGER,
            ]
        );
    }

    public function countForAdminPanel(): int
    {
        $sql = 'SELECT COUNT(id) FROM clubs';
        $stmt = $this->entityManager->getConnection()->prepare($sql);

        // @phpstan-ignore-next-line
        return (int) $stmt->executeQuery()->fetchOne();
    }

    public function save(Club $club): void
    {
        $this->entityManager->persist($club);
        $this->entityManager->flush();
    }

    public function delete(Club $club): void
    {
        $this->entityManager->remove($club);
        $this->entityManager->flush();
    }
}
