<?php

declare(strict_types=1);

namespace App\DTO\ContactUs;

class GrowWithUsDTO
{
    public readonly ?int $id;

    public readonly string $name;

    public readonly string $email;

    public readonly string $phone;

    public readonly string $business_details;

    public readonly string $business_address;

    public readonly string $website;

    public readonly array $services;

    // public readonly ?string $attachments;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->name = $data['name'];
        $this->email = $data['email'];
        $this->phone = $data['phone'];
        $this->business_details = $data['business_details'];
        $this->business_address = $data['business_address'];
        $this->website = $data['website'];
        $this->services = $data['services'] ?? [];
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'business_details' => $this->business_details,
            'business_address' => $this->business_address,
            'website' => $this->website,
            'services' => $this->services,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
