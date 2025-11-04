<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Domain\Entity\User;
use App\Domain\Interface\UserRepositoryInterface;
use App\Infrastructure\Trait\DatabaseOperationsTrait;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements UserRepositoryInterface
{
    use DatabaseOperationsTrait;

    private const ALIAS = 'user';

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function emailExists(string $email): bool
    {
        return $this->findOneBy(['email' => $email]) !== null;
    }

    public function getByEmail(string $email): ?User
    {
        return $this->findOneBy(['email' => $email]);
    }

    public function referralExists(string $referralCode): bool
    {
        return $this->findOneBy([User::REFERRAL => $referralCode]) !== null;
    }

    public function getLoginCode(string $code): array|null
    {
        $qb = $this->createQueryBuilder(self::ALIAS);
        $expr = $qb->expr();

        return $qb->select(self::ALIAS . '.' . User::LOGIN_CODE, self::ALIAS . '.' . User::LOGIN_CODE_DATETIME)
            ->where($expr->eq(self::ALIAS . '.' . User::LOGIN_CODE, ':loginCode'))
            ->andWhere($expr->isNotNull(self::ALIAS . '.' . User::LOGIN_CODE_DATETIME))
            ->setParameter('loginCode', $code)
            ->getQuery()
            ->getArrayResult()[0] ?? null;
    }

    public function getByLoginCode(string $code): ?User
    {
        return $this->findOneBy([User::LOGIN_CODE => $code]);
    }

    /** @return array<int, array{username: string, points: int}> */
    public function findTopByScore(int $limit = 10): array
    {
        $qb = $this->createQueryBuilder(self::ALIAS);
        $expr = $qb->expr();

        $qb->select(self::ALIAS . '.' . User::USERNAME . ' AS username', self::ALIAS . '.' . User::SCORE . ' AS points')
            ->andWhere($expr->isNotNull(self::ALIAS . '.' . User::SCORE))
            ->andWhere($expr->gt(self::ALIAS . '.' . User::SCORE, 0))
            ->orderBy(self::ALIAS . '.' . User::SCORE, 'ASC')
            ->setMaxResults($limit);

        /** @retrun array<int, array{username: string, points: int}> */
        return $qb->getQuery()->getArrayResult();
    }

    /**
     * @param array<string, mixed> $criteria
     * @param array<string, string>|null $orderBy
     */
    public function findOneBy(array $criteria, array $orderBy = null): ?User
    {
        return parent::findOneBy($criteria, $orderBy);
    }

    public function countReferredUsers(string $referralCode): int
    {
        $qb = $this->createQueryBuilder(self::ALIAS);
        $expr = $qb->expr();

        return (int)$qb->select($expr->count(self::ALIAS . '.' . User::ID))
            ->andWhere($expr->eq(self::ALIAS . '.' . User::REFERRED, ':referralCode'))
            ->setParameter('referralCode', $referralCode)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /** @return array<User> */
    public function findAll(): array
    {
        return parent::findAll();
    }
}
