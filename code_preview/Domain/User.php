<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\Enum\Role;
use App\Domain\Enum\UserStatus;
use App\Domain\Trait\IdentifiableTrait;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity]
#[ORM\Index(name: 'email_idx', columns: ['email'])]
#[ORM\Index(name: 'referral_idx', columns: ['referral'])]
#[ORM\Table(name: 'users')]
class User implements UserInterface
{
    public const ID = 'id';
    public const REFERRAL = 'referral';
    public const LOGIN_CODE = 'loginCode';
    public const LOGIN_CODE_DATETIME = 'loginCodeDatetime';
    public const USERNAME = 'username';
    public const EMAIL = 'email';
    public const COUNTRY = 'country';
    public const QUIZ = 'quiz';
    public const STATUS = 'status';
    public const SCORE = 'score';
    public const REFERRED = 'referred';

    use IdentifiableTrait;
    use TimestampableEntity;

    #[ORM\Column(type: 'string', length: 255)]
    public string $username;

    #[ORM\Column(type: 'string', length: 255, unique: true)]
    private string $email;

    #[ORM\Column(type: 'string', length: 2, nullable: true)]
    private string|null $country = null;

    /** @var array<array<string, mixed>>|null */
    #[ORM\Column(type: 'json', nullable: true)]
    private array|null $quiz = null;

    #[ORM\Column(
        type: 'string',
        length: 50,
        enumType: UserStatus::class,
        options: ['default' => UserStatus::BITCOINER->value]
    )]
    private UserStatus $status = UserStatus::BITCOINER;

    #[ORM\Column(type: 'integer', nullable: true)]
    private int|null $score = null;

    // This should be a standalone entity
    #[ORM\Column(type: 'string', length: 6, nullable: true)]
    private string|null $loginCode = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private DateTimeImmutable|null $loginCodeDatetime = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private string|null $referral = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private string|null $referred = null;

    /** @var array<string> */
    #[ORM\Column(type: 'json')]
    private array $roles = [Role::ROLE_USER->value];
    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private string|null $ip;

    public function __construct(string $username, string $email)
    {
        $this->username = $username;
        $this->setEmail($email);

        $this->ip = $_SERVER["HTTP_X_REAL_IP"] ?? null;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    public function getRoles(): array
    {
        return array_values(
            array_unique($this->roles)
        );
    }

    /** @param array<string> $roles */
    public function setRoles(array $roles): void
    {
        $this->roles = $roles;
    }

    public function eraseCredentials(): void
    {
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = strtolower(
            trim($email)
        );
    }

    public function getCountry(): string|null
    {
        return $this->country;
    }

    public function setCountry(string|null $country): void
    {
        $this->country = $country;
    }

    /** @return array<string, mixed>|null */
    public function getQuiz(): array|null
    {
        return $this->quiz;
    }

    /** @param array<string, mixed>|null $quiz */
    public function setQuiz(array|null $quiz): void
    {
        if ($this->quiz === null) {
            $this->quiz = $quiz;
        } elseif ($quiz !== null) {
            $this->quiz = array_merge($this->quiz, $quiz);
        }
    }

    public function getStatus(): UserStatus
    {
        return $this->status;
    }

    public function setStatus(UserStatus $status): void
    {
        $this->status = $status;
    }

    public function getScore(): int|null
    {
        return $this->score;
    }

    public function incrementScore(int $score): void
    {
        $this->score += $score;
    }

    public function getLoginCode(): string|null
    {
        return $this->loginCode;
    }

    public function setLoginCode(string|null $loginCode): void
    {
        $this->loginCode = $loginCode;
    }

    public function getLoginCodeDatetime(): DateTimeImmutable|null
    {
        return $this->loginCodeDatetime;
    }

    public function setLoginCodeDatetime(DateTimeImmutable|null $loginCodeDatetime): void
    {
        $this->loginCodeDatetime = $loginCodeDatetime;
    }

    public function getReferral(): string|null
    {
        return $this->referral;
    }

    public function setReferral(string|null $referral): void
    {
        $this->referral = $referral;
    }

    public function getReferred(): string|null
    {
        return $this->referred;
    }

    public function setReferred(string|null $referred): void
    {
        $this->referred = $referred;
    }

    public function getIp(): ?string
    {
        return $this->ip;
    }

    public function setIp(?string $ip): void
    {
        $this->ip = $ip;
    }
}
