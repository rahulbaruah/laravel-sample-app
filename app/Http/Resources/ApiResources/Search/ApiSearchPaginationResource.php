<?php
declare(strict_types=1);

namespace App\Http\Resources\ApiResources\Search;

use App\Http\Resources\ApiResources\Product\ApiProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApiSearchPaginationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => ApiProductResource::collection($this->load(['activeProductMedia', 'activeProductB2cOffer', 'productB2cPrice'])),
            'pagination' => [
                'current_page' => $this->currentPage(),
                'first_page_url' => $this->getOptions()['path'].'?'.$this->getOptions()['pageName'].'=1',
                'prev_page_url' => $this->previousPageUrl(),
                'next_page_url' => $this->nextPageUrl(),
                'last_page_url' => $this->getOptions()['path'].'?'.$this->getOptions()['pageName'].'='.$this->lastPage(),
                'last_page' => $this->lastPage(),
                'per_page' => $this->perPage(),
                'total' => $this->total(),
                'path' => $this->getOptions()['path'],
            ],
        ];
    }
}
