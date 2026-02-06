<?php
declare(strict_types=1);

namespace App\Http\Resources\Product;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductApprovalResource extends JsonResource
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
            'is_approved' => $this->is_approved ?? null,
            'approval_notes' => $this->approval_notes ?? null,
            'is_available_google_merchant' => $this->is_available_google_merchant ?? null,
            'approved_by' => $this->approvedBy?->name,
        ];
    }
}
