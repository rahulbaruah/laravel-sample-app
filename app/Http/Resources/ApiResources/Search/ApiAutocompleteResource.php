<?php
declare(strict_types=1);

namespace App\Http\Resources\ApiResources\Search;

use App\Services\Product\ProductMediaHelperService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiAutocompleteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /* $productMedia = $this->whenLoaded('activeProductMedia', function () {
            return (new ProductMediaHelperService)->mainMediaForAutocomplete($this->activeProductMedia);
        }); */

        $productMedia = $this->relationLoaded('activeProductMedia')
            ? (new ProductMediaHelperService)->mainMediaForAutocomplete($this->activeProductMedia)
            : ($this->load('activeProductMedia')
                ? (new ProductMediaHelperService)->mainMediaForAutocomplete($this->activeProductMedia)
                : null);

        return [
            'id' => $this->id,
            'product_name' => $this->product_name,
            'path' => $this->path ?? null,
            'media' => [
                'main' => $productMedia,
            ],
        ];
    }
}
