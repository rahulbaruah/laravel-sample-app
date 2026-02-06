<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Contracts\Permission\PermissionRepositoryInterface;
use App\DTO\PermissionDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Http\Resources\PermissionResource;
use App\Services\ApiResponserService;
use Illuminate\Http\JsonResponse;

// use Illuminate\Http\Response;

class AdminPermissionController extends Controller
{
    public function __construct(private PermissionRepositoryInterface $permissionRepository) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return PermissionResource::collection($this->permissionRepository->index());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(PermissionRequest $request): JsonResponse
    {
        $this->permissionRepository->store(new PermissionDTO($request->validated()));

        return (new ApiResponserService)->successResponse(message: __('Permission created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $data = [
            'permission' => new PermissionResource($this->permissionRepository->view($id)),
        ];

        return (new ApiResponserService)->successResponse($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): JsonResponse
    {
        return $this->show($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PermissionRequest $request, int $id): JsonResponse
    {
        $this->permissionRepository->update(new PermissionDTO($request->validated()), $id);

        return (new ApiResponserService)->successResponse(message: __('Permission updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        // $permission->delete();

        // $this->permissionRepository->destroy($id);

        return (new ApiResponserService)->errorResponse(message: __('Permission cannot be deleted.'));
    }
}
