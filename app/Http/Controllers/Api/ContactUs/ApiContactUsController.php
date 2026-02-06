<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\ContactUs;

use App\DTO\ContactUs\ContactUsDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ContactUs\ContactUsStoreRequest;
use App\Mail\Api\ContactUs\ContactUsMessageSubmitted;
use App\Repositories\ApiRepositories\ContactUs\ApiContactUsRepository;
use App\Services\ApiResponserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ApiContactUsController extends Controller
{
    const TEMP_FOLDER = 'tmp/images/contactus';

    public function __construct(
        private ApiContactUsRepository $apiContactUsRepository
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'address' => settingValue('PUBLIC_OFC_ADDRESS'),
            'phone' => settingValue('PUBLIC_OFC_PHONE'),
            'email' => settingValue('PUBLIC_OFC_EMAIL'),
            'map' => settingValue('PUBLIC_OFC_MAP'),
        ];

        return (new ApiResponserService)->successResponse($data);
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
    public function store(ContactUsStoreRequest $request)
    {
        $validated = $request->validated();

        $contactUsDTO = new ContactUsDTO($validated);

        $contactUsMessage = $this->apiContactUsRepository->store($contactUsDTO);

        if ($contactUsMessage && $request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if ($file->isValid()) {
                    $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $fileNameWthOriginalExt = clean($originalName).'-'.uniqid().'.'.$file->extension();
                    $file->move(storage_path(self::TEMP_FOLDER), $fileNameWthOriginalExt);
                    $filePath = storage_path(self::TEMP_FOLDER.'/'.$fileNameWthOriginalExt);
                    dispatch(new \App\Jobs\ContactUs\ContactUsFileUploadJob($filePath, $contactUsMessage->id));
                }
            }
        }

        Mail::to(config('settings.support_mail'))->queue((new ContactUsMessageSubmitted($contactUsMessage))->onQueue('emails'));

        return (new ApiResponserService)->successResponse(message: __('Message Sent Successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
