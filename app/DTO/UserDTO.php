<?php

declare(strict_types=1);

namespace App\DTO;

class UserDTO
{
    /*
        https://www.php.net/manual/en/migration71.new-features.php
        Type declarations for parameters and return values can now be marked as nullable
        by prefixing the type name with a question mark (?). This signifies that as well
        as the specified type, null can be passed as an argument, or returned as a value, respectively.
     */

    public readonly ?int $id;

    public readonly string $name;

    public readonly ?string $email;

    public readonly ?string $password;

    public readonly ?string $phone;

    public readonly ?string $phone_country_data;

    public readonly ?string $role;

    public readonly string $gender;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->name = $data['name'];
        $this->email = $data['email'] ?? null;
        $this->password = $data['password'] ?? null;
        $this->phone = $data['phone'] ?? null;
        $this->phone_country_data = $data['phone_country_data'] ?? null;
        $this->role = $data['role'] ?? null;
        $this->gender = $data['gender'];
    }

    /* public static function fromArray(array $data): self
    {
        return new self(
            $data['id'] ?? null,
            $data['name'],
            $data['email'] ?? null,
            $data['password'] ?? null,
            $data['phone'] ?? null,
        );
    } */

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password,
            'phone' => $this->phone,
            'phone_country_data' => $this->phone_country_data,
            'gender' => $this->gender,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }

    public function getRole()
    {
        return $this->role;
    }
}
