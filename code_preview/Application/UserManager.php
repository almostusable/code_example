<?php

declare(strict_types=1);

namespace App\Application\Manager;

use App\Domain\Entity\User;
use App\Domain\Interface\UserRepositoryInterface;

final readonly class UserManager
{
    public function __construct(
        private UserRepositoryInterface $userRepository,
    ) {
    }

    public function save(User $user): void
    {
        $this->userRepository->save($user);
    }
}
