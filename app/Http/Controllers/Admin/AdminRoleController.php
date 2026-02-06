<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Contracts\Role\RoleRepositoryInterface;
use App\DTO\RoleDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use App\Http\Resources\PermissionResource;
use App\Http\Resources\RoleResource;
use App\Services\ApiResponserService;
use Illuminate\Http\JsonResponse;

class AdminRoleController extends Controller
{
    public function __construct(private RoleRepositoryInterface $roleRepository)
    {
        // $this->middleware(
        // 'permission:list-roles|create-roles|edit-roles|delete-roles',
        // ['only' => ['index', 'show']]);
        // $this->middleware('permission:create-roles', ['only' => ['create', 'store']]);
        // $this->middleware('permission:edit-roles', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:delete-roles', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return RoleResource::collection($this->roleRepository->index());

        // return Inertia('Roles/Index')->with([
        //     'roles' => $roles,
        //     'i' => (request()->input('page', 1) - 1) * 10,
        // ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): JsonResponse
    {
        $data = ['permissions' => PermissionResource::collection($this->roleRepository->getAllPermissions())];

        return (new ApiResponserService)->successResponse($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoleRequest $request): JsonResponse
    {
        $this->roleRepository->store(new RoleDTO($request->validated()));

        return (new ApiResponserService)->successResponse(message: __('Role created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $role = $this->roleRepository->view($id);
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        $data = [
            'role' => new RoleResource($role),
            'rolePermissions' => $rolePermissions,
            'permissions' => PermissionResource::collection($this->roleRepository->getAllPermissions()),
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
    public function update(RoleRequest $request, int $id): JsonResponse
    {
        $this->roleRepository->update(new RoleDTO($request->validated()), $id);

        return (new ApiResponserService)->successResponse(message: __('Role updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        if ($this->roleRepository->destroy($id)) {
            return (new ApiResponserService)->successResponse(message: __('Role deleted successfully.'));
        }

        return (new ApiResponserService)->errorResponse(message: __('Super Admin role cannot be deleted.'));
    }
}
