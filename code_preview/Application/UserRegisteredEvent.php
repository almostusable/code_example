<?php

declare(strict_types=1);

namespace App\Application\Event;

use App\Domain\Entity\User;
use Symfony\Contracts\EventDispatcher\Event;

final class UserRegisteredEvent extends Event
{
    public const NAME = 'user.registered';

    private User $user;
    private string|null $referralCode;

    public function __construct(
        User $user,
        string|null $referralCode = null
    )
    {
        $this->user = $user;
        $this->referralCode = $referralCode;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getReferralCode(): string|null
    {
        return $this->referralCode;
    }
}
