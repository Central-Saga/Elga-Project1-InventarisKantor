<?php

namespace App\DTOs;

final readonly class UserData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $role,
        public ?string $password = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) $data['name'],
            email: (string) $data['email'],
            role: (string) $data['role'],
            password: isset($data['password']) && $data['password'] !== '' ? (string) $data['password'] : null,
        );
    }
}
