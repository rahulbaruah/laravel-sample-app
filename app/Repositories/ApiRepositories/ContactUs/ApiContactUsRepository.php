<?php

declare(strict_types=1);

namespace App\Repositories\ApiRepositories\ContactUs;

use App\DTO\ContactUs\ContactUsDTO;
use App\Models\ContactUsMessage;

class ApiContactUsRepository
{
    const PER_PAGE = 10;

    private $model;

    public function __construct(ContactUsMessage $model)
    {
        $this->model = $model;
    }

    public function store($dto)
    {
        if ($dto instanceof ContactUsDTO) {
            return $this->model::create($dto->toArray());
        }
    }

    public function updateAttachments(string $attachmentPath, int $id)
    {
        $previousAttachments = $this->model::whereId($id)->first()?->attachments;
        $attachments = array_merge($previousAttachments ?? [], [$attachmentPath]);

        return $this->model::whereId($id)->update(['attachments' => $attachments]);
    }
}
