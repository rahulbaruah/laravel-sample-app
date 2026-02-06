<?php
declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShopResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'seller_id' => $this->seller_id ?? null,
            'shop_name' => $this->shop_name,
            // 'path' => $this->path ?? null,
            'title' => $this->title ?? null,
            'description' => $this->description ?? null,
            'shop_contact_no' => $this->shop_contact_no ?? null,
            'shop_whatsapp_no' => $this->shop_whatsapp_no ?? null,
            'approval_notes' => $this->approval_notes ?? null,
            'is_approved' => $this->is_approved ?? null,
            'is_active' => $this->is_active ?? null,
            'is_available_google_merchant' => $this->is_available_google_merchant ?? null,
            'tag_names' => $this->getTagNames(),
        ];
    }
}
