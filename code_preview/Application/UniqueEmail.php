<?php

declare(strict_types=1);

namespace App\Application\Manager;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute]
final class UniqueEmail extends Constraint
{
    public string $message = 'The email "{{ email }}" is already used.';

    public function __construct(
        mixed $options = null,
        /** @var array<string> $groups */
        ?array $groups = null,
        mixed $payload = null,
    ) {
        parent::__construct($options, $groups, $payload);
    }

    public function validatedBy(): string
    {
        return self::class . 'Validator';
    }
}
