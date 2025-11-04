<?php

declare(strict_types=1);

namespace App\Domain\Factory;

use App\Domain\Entity\User;
use App\Domain\Service\ReferralGenerator;

final readonly class UserFactory
{
    public function __construct(
        private ReferralGenerator $referralGenerator
    ) {
    }

    /** @param array<array<string, mixed>>|null $quiz */
    public function create(
        string $name,
        string $email,
        string|null $referred = null,
        array|null $quiz = null,
    ): User {
        $user = new User(
            $name,
            $email
        );

        $referral = $this->referralGenerator->generate();

        $user->setReferred($referred);
        $user->setReferral($referral);
        $user->setQuiz($quiz);

        return $user;
    }
}
