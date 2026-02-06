<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\DTO\SettingDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Http\Resources\SettingResource;
use App\Repositories\Setting\SettingRepository;
use App\Services\ApiResponserService;

// use App\Models\Setting;

class AdminSettingController extends Controller
{
    public function __construct(private SettingRepository $settingRepository)
    {
        // app()->singleton(DefaultRepositoryInterface::class, SettingRepository::class);
        // $this->settingRepository = app()->make('App\Contracts\DefaultRepositoryInterface');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return SettingResource::collection($this->settingRepository->index());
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
    public function store(SettingRequest $request)
    {
        $this->settingRepository->store(new SettingDTO($request->validated()));

        return (new ApiResponserService)->successResponse(message: __('Setting created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $data = [
            'setting' => new SettingResource($this->settingRepository->view($id)),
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
    public function update(SettingRequest $request, int $id)
    {
        $this->settingRepository->update(new SettingDTO($request->validated()), $id);

        return (new ApiResponserService)->successResponse(message: __('Setting updated successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        if ($this->settingRepository->destroy($id)) {
            return (new ApiResponserService)->successResponse(message: __('Setting deleted successfully.'));
        }

        return (new ApiResponserService)->errorResponse(message: __('Setting cannot be deleted.'));
    }
}
