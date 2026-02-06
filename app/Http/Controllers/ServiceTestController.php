<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Events\TestBroadcastingProduction;
use App\Libraries\DisposableDomainList;
use Cache;

use function extension_loaded;

use Jcupitt\Vips;

class ServiceTestController extends Controller
{
    public function TestCache()
    {
        Cache::put('test_key', 'test_value-'.time());

        $value = Cache::get('test_key');

        return response()->json('Cache Test Successful. '.$value);
    }

    public function TestMailQueue()
    {
        dispatch(new \App\Jobs\TestEmailQueueJob([
            'email' => 'baruah.rahul.88@gmail.com',
            // 'subject' => 'Test Email Queue',
            // 'message' => 'This is a test email sent to verify the mail queue functionality.',
        ]))->onQueue('emails');

        return response()->json('Mail Queue Test Successful.');
    }

    public function TestBroadcasting()
    {
        TestBroadcastingProduction::dispatch('This is a test broadcast message.');

        return response()->json('Broadcasting Test Processed.');

        /* // New Pusher instance with our config data
        $pusher = new Pusher(
            config('broadcasting.connections.pusher.key'),
            config('broadcasting.connections.pusher.secret'),
            config('broadcasting.connections.pusher.app_id'),
            config('broadcasting.connections.pusher.options')
        );

        // Enable pusher logging - I used an anonymous class and the Monolog
        $logger = Log::getLogger();
        $pusher->setLogger($logger);

        // Your data that you would like to send to Pusher
        $data = ['text' => 'hello world from Laravel'];

        // Sending the data to channel: "test_channel" with "my_event" event
        $pusher->trigger('my-channel', 'my-event', $data);

        return response()->json('Broadcasting Test Successful.'); */
    }

    public function TestVips()
    {
        if (extension_loaded('ffi')) {
            echo 'FFI is enabled.'.PHP_EOL;
        } else {
            echo 'FFI is disabled.'.PHP_EOL;
        }

        // handy for Windows
        // Vips\FFI::addLibraryPath('/usr/lib/');

        // check libvips version
        $version = Vips\Config::version();

        return response()->json('VIPS Test Successful - '.$version.'. VIPS extension not loaded.');
    }

    public function TestBlacklistedMails()
    {
        $disposableDomainList = new DisposableDomainList;

        return response()->json($disposableDomainList->getBlacklistedDomains());
    }
}
