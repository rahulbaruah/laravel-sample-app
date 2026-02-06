<?php

declare(strict_types=1);

namespace App\DTO\Account;

class UserPasswordDTO
{
    public readonly string $current_password;

    public readonly string $password;

    public readonly string $password_confirmation;

    public function __construct(array $data)
    {
        $this->current_password = $data['current_password'];
        $this->password = $data['password'];
        $this->password_confirmation = $data['password_confirmation'];
    }

    /* public function toArray(): array
    {
        $data = [
            'current_password' => $this->current_password,
            'password' => $this->password,
            'password_confirmation' => $this->password_confirmation,
        ];

        return $data;
    } */
}
