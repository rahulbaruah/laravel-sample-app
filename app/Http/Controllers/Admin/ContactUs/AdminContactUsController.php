<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\ContactUs;

use App\Contracts\ContactUs\ContactUsRepositoryInterface;
use App\Http\Controllers\Controller;
use App\Http\Resources\ContactUs\ContactUsResource;
use Illuminate\Http\Request;

class AdminContactUsController extends Controller
{
    public function __construct(private ContactUsRepositoryInterface $contactUsRepository) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return ContactUsResource::collection($this->contactUsRepository->index());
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        return new ContactUsResource($this->contactUsRepository->view($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        //
    }
}
