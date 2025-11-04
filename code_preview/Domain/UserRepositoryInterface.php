<?php

declare(strict_types=1);

namespace App\Domain\Interface;

use App\Domain\Entity\User;

interface UserRepositoryInterface
{
    public function save(User $user): void;
    public function emailExists(string $email): bool;
    public function getByEmail(string $email): ?User;
    public function referralExists(string $referralCode): bool;

    /** @return array<string, mixed>|null */
    public function getLoginCode(string $code): array|null;
    public function getByLoginCode(string $code): ?User;
    /** @return array<int, array{username: string, points: int}> */
    public function findTopByScore(int $limit = 10): array;
    /**
     * @param array<string, mixed> $criteria
     * @param array<string, string>|null $orderBy
     */
    public function findOneBy(array $criteria, array $orderBy = null): ?User;
    public function countReferredUsers(string $referralCode): int;
    /** @return array<User> */
    public function findAll(): array;
}
