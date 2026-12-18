<?php

declare(strict_types=1);

namespace Fantasy\Fixtures\Infrastructure\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Fantasy\Fixtures\Domain\Aggregate\Fixture;
use Fantasy\Fixtures\Domain\Exception\FixtureNotFoundException;
use Fantasy\Fixtures\Domain\Repository\FixtureRepositoryInterface;
use Fantasy\Fixtures\Domain\ValueObject\FixtureStatus;
use Symfony\Component\Uid\Uuid;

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

    public function get(Uuid $id): Fixture
    {
        $fixture = $this->entityManager->find(Fixture::class, $id);

        if (!$fixture instanceof Fixture) {
            throw FixtureNotFoundException::forId($id);
        }

        return $fixture;
    }

    /**
     * @return array<int, array{
     *  id: string,
     *  gameweek_id: string,
     *  home_club_name: string,
     *  away_club_name: string,
     *  match_date: string,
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
                f.id,
                f.gameweek_id,
                hc.full_name AS home_club_name,
                ac.full_name AS away_club_name,
                f.match_date,
                f.status,
                f.home_goals,
                f.away_goals
            FROM fixtures f
            INNER JOIN clubs hc ON f.home_club_id = hc.id
            INNER JOIN clubs ac ON f.away_club_id = ac.id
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

    public function save(Fixture $fixture): void
    {
        $this->entityManager->persist($fixture);
        $this->entityManager->flush();
    }

    public function findScheduledFixturesToStart(\DateTimeImmutable $now): array
    {
        // @phpstan-ignore-next-line
        return $this->createQueryBuilder('f')
            ->where('f.status = :status')
            ->andWhere('f.matchDate <= :now')
            ->setParameter('status', FixtureStatus::SCHEDULED)
            ->setParameter('now', $now)
            ->orderBy('f.matchDate', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findLiveFixturesToFinish(\DateTimeImmutable $threshold): array
    {
        // @phpstan-ignore-next-line
        return $this->createQueryBuilder('f')
            ->where('f.status = :status')
            ->andWhere('f.matchDate <= :threshold')
            ->setParameter('status', FixtureStatus::LIVE)
            ->setParameter('threshold', $threshold)
            ->orderBy('f.matchDate', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
