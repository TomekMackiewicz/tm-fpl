<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Infrastructure\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Fantasy\Fixtures\Domain\Repository\FixtureRepositoryInterface;

/**
 * @extends ServiceEntityRepository<Fixture>
 */
final class FixtureRepository extends ServiceEntityRepository implements FixtureRepositoryInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        ManagerRegistry $registry,
    ) {
        parent::__construct($registry, Fixture::class);
    }

    /**
     * @return array<int, array{
     *  id: string,
     *  gameweek_id: string,
     *  home_club_id: string,
     *  away_club_id: string,
     *  match_date: \DateTimeImmutable,
     *  status: string,
     *  home_goals: int,
     *  away_goals: int
     * }>
     */
    public function getListForAdminPanel(int $page, int $limit): array
    {
        $offset = ($page - 1) * $limit;

        // @phpstan-ignore-next-line
        return $this->entityManager->getConnection()->fetchAllAssociative(
            'SELECT
                id,
                gameweek_id,
                home_club_id,
                away_club_id,
                match_date,
                status,
                home_goals,
                away_goals
            FROM fixtures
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
        $sql = 'SELECT COUNT(id) FROM fixtures';
        $stmt = $this->entityManager->getConnection()->prepare($sql);

        // @phpstan-ignore-next-line
        return (int) $stmt->executeQuery()->fetchOne();
    }
}
