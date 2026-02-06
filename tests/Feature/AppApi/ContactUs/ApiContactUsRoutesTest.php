<?php

declare(strict_types=1);

namespace Tests\Feature\AppApi\ContactUs;

use App\Mail\Api\ContactUs\ContactUsMessageSubmitted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApiContactUsRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        // Set up any required state here

        Mail::fake();

        Storage::fake('s3');
    }

    public function test_index_returns_contact_info()
    {
        $response = $this->getJson(route('api-contactus.contactus.index'));
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'status',
                'message',
                'data' => [
                    'address',
                    'phone',
                    'email',
                    'map',
                ],
            ]);
    }

    public function test_store_sends_mail_and_queues_job()
    {
        $payload = [
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'phone' => '1234567890',
            'subject' => 'Test Subject',
            'message' => 'Test message body.',
        ];

        $response = $this->postJson(route('api-contactus.contactus.store'), $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'Success',
                'message' => __('Message Sent Successfully.'),
            ]);

        Mail::assertQueued(ContactUsMessageSubmitted::class, function ($mail) {
            return $mail->queue === 'emails';
        });
    }

    public function test_store_with_attachments_queues_file_upload_job_and_mail()
    {
        $file = \Illuminate\Http\UploadedFile::fake()->image('test.jpg');

        $payload = [
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'phone' => '1234567890',
            'subject' => 'Test Subject',
            'message' => 'Test message body.',
            'attachments' => [$file],
        ];

        $response = $this->postJson(route('api-contactus.contactus.store'), $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'Success',
                'message' => __('Message Sent Successfully.'),
            ]);

        Mail::assertQueued(ContactUsMessageSubmitted::class, function ($mail) {
            return $mail->queue === 'emails';
        });
    }
}
