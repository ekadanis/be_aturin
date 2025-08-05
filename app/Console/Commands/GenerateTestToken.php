<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class GenerateTestToken extends Command
{
    protected $signature = 'firebase:generate-test-token';
    protected $description = 'Generate test FCM token for testing';

    public function handle()
    {
        try {
            $factory = (new Factory)->withServiceAccount(storage_path('app/firebase/firebase-credentials.json'));
            $messaging = $factory->createMessaging();

            // Generate a test token (ini adalah fake token untuk testing)
            $testToken = 'test_token_' . time() . '_' . random_int(1000, 9999);

            $this->info("Test FCM Token generated:");
            $this->info($testToken);
            $this->info("");
            $this->info("You can use this token for testing in Postman.");
            $this->info("Note: This is a fake token for API testing only, not for real FCM delivery.");

            return 0;
        } catch (\Exception $e) {
            $this->error("Error generating test token: " . $e->getMessage());
            return 1;
        }
    }
}
