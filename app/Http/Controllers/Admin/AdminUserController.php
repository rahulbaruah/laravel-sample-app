<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Contracts\User\UserRepositoryInterface;
use App\DTO\UserDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\RoleResource;
use App\Http\Resources\UserResource;
use App\Services\ApiResponserService;
use Illuminate\Http\JsonResponse;

class AdminUserController extends Controller
{
    public function __construct(private UserRepositoryInterface $userRepository)
    {
        // $this->middleware(
        // 'permission:list-users|create-users|edit-users|delete-users',
        // ['only' => ['index', 'show']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return UserResource::collection($this->userRepository->index());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): JsonResponse
    {
        $data = ['roles' => RoleResource::collection($this->userRepository->getAllRoles())];

        return (new ApiResponserService)->successResponse($data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request): JsonResponse
    {
        $this->userRepository->store(new UserDTO($request->validated()));

        return (new ApiResponserService)->successResponse(message: __('User created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $data = [
            'user' => new UserResource($this->userRepository->view($id)),
            'roles' => RoleResource::collection($this->userRepository->getAllRoles()),
        ];

        return (new ApiResponserService)->successResponse($data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id): JsonResponse
    {
        // $userRole = $user->roles->pluck('name')->toArray()[0] ?? '';
        return $this->show($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, int $id): JsonResponse
    {
        $this->userRepository->update(new UserDTO($request->validated()), $id);

        return (new ApiResponserService)->successResponse(message: __('User updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        if ($this->userRepository->destroy($id)) {
            return (new ApiResponserService)->successResponse(message: __('User deleted successfully.'));
        }

        return (new ApiResponserService)->errorResponse(message: __('Admin user cannot be deleted.'));
    }
}
