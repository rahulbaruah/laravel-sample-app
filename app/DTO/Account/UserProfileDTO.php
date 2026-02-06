<?php

declare(strict_types=1);

namespace App\DTO\Account;

class UserProfileDTO
{
    public readonly string $name;

    // public readonly ?string $email;

    // public readonly ?string $password;

    public readonly ?string $phone;

    public function __construct(array $data)
    {
        $this->name = $data['name'];
        // $this->password = $data['password'] ?? null;
        $this->phone = $data['phone'] ?? null;
    }

    public function toArray(): array
    {
        $data['name'] = $this->name;

        // if ($this->password) {
        //     $data['password'] = $this->password;
        // }

        if ($this->phone) {
            $data['phone'] = $this->phone;
        }

        return $data;
    }
}
