<?php
declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\UserAuthorizationService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'email_verified_flag' => (bool) ($this->email_verified_at ?? false),
            'phone_verified_flag' => (bool) ($this->phone_verified_at ?? false),
            'user_permissions' => (new UserAuthorizationService)->getAuthorizations($this->resource),
        ];
    }
}
