<?php

declare(strict_types=1);

namespace App\DTO\ContactUs;

class ContactUsDTO
{
    public readonly ?int $id;

    public readonly string $name;

    public readonly string $email;

    public readonly string $phone;

    public readonly string $subject;

    public readonly string $message;

    // public readonly ?string $attachments;

    public function __construct(array $data)
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->name = $data['name'];
        $this->email = $data['email'];
        $this->phone = $data['phone'];
        $this->subject = $data['subject'];
        $this->message = $data['message'];
        // $this->attachments = $data['attachments'] ?? null;
    }

    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subject' => $this->subject,
            'message' => $this->message,
            // 'attachments' => $this->attachments,
        ];

        if ($this->id === null) {
            unset($data['id']);
        }

        return $data;
    }
}
