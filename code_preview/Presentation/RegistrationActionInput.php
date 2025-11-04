<?php

declare(strict_types=1);

namespace App\Presentation\Input;

use App\Application\Validator\UniqueEmail;
use App\Application\Validator\UniqueUsername;
use Symfony\Component\Validator\Constraints as Assert;

final class RegistrationActionInput
{
    #[Assert\NotBlank]
    #[Assert\NotNull]
    #[UniqueUsername]
    public string $name;

    #[Assert\NotBlank]
    #[Assert\NotNull]
    #[UniqueEmail]
    #[Assert\Email]
    public string $email;

    #[Assert\Length(min: 10, max: 20)]
    public string|null $referral = null;

    /** @var array<array<string, mixed>>|null */
    public array|null $quiz = null;
}
