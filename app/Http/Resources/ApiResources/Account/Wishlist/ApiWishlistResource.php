<?php
declare(strict_types=1);

namespace App\Http\Resources\ApiResources\Account\Wishlist;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiWishlistResource extends JsonResource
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
            'list_name' => $this->list_name,
        ];
    }
}
