<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Contracts\FeaturedListRepositoryInterface;
use App\DTO\FeaturedListDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FeaturedListRequest;
use App\Http\Resources\Admin\FeaturedListResource;
use App\Services\ApiResponserService;

class AdminFeaturedListController extends Controller
{
    public function __construct(private FeaturedListRepositoryInterface $featuredListRepository) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return FeaturedListResource::collection($this->featuredListRepository->index());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FeaturedListRequest $request)
    {
        $this->featuredListRepository->store(new FeaturedListDTO($request->validated()));

        return (new ApiResponserService)->successResponse(message: __('Featured list created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $data = [
            'featured_list' => new FeaturedListResource($this->featuredListRepository->view($id)),
        ];

        return (new ApiResponserService)->successResponse($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        return $this->show($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FeaturedListRequest $request, int $id)
    {
        $this->featuredListRepository->update(new FeaturedListDTO($request->validated()), $id);

        return (new ApiResponserService)->successResponse(message: __('Featured list updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        if ($this->featuredListRepository->destroy($id)) {
            return (new ApiResponserService)->successResponse(message: __('Featured list deleted successfully.'));
        }

        return (new ApiResponserService)->errorResponse(message: __('Featured list cannot be deleted.'));
    }
}
