<?php

declare(strict_types=1);

namespace App\Domain\Service;

use App\Domain\Interface\UserRepositoryInterface;

final class ReferralGenerator
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {
    }

    private const LENGTH = 10;
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    private const ALPHABET_LENGTH = 32; // 24 letters + 8 digits

    public function generate(): string
    {
        $code = $this->generateCode();

        while ($this->validate($code) === false) {
            $code = $this->generateCode();
        }

        return $code;
    }

    private function generateCode(): string
    {
        $code = '';

        for ($i = 0; $i < self::LENGTH; $i++) {
            $index = random_int(0, self::ALPHABET_LENGTH - 1);
            $code .= self::ALPHABET[$index];
        }

        return $code;
    }

    private function validate(string $code): bool
    {
        return $this->userRepository->referralExists($code) === false;
    }
}
