<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Exception;

class SendFCMNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 60;

    protected $deviceToken;
    protected $title;
    protected $body;
    protected $data;

    /**
     * Create a new job instance.
     */
    public function __construct(string $deviceToken, string $title, string $body, array $data = [])
    {
        $this->deviceToken = $deviceToken;
        $this->title = $title;
        $this->body = $body;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $factory = (new Factory)->withServiceAccount(storage_path('app/firebase/firebase-credentials.json'));
            $messaging = $factory->createMessaging();

            $notification = Notification::create($this->title, $this->body);

            $message = CloudMessage::withTarget('token', $this->deviceToken)
                ->withNotification($notification)
                ->withData($this->data);

            $messaging->send($message);

            Log::info('Notifikasi FCM berhasil dikirim', [
                'token' => $this->deviceToken,
                'title' => $this->title,
                'body' => $this->body
            ]);

        } catch (Exception $e) {
            Log::error('Gagal mengirim notifikasi FCM', [
                'error' => $e->getMessage(),
                'token' => $this->deviceToken,
                'title' => $this->title
            ]);

            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(Exception $exception): void
    {
        Log::error('Notifikasi FCM gagal dikirim secara permanen', [
            'error' => $exception->getMessage(),
            'token' => $this->deviceToken,
            'title' => $this->title
        ]);
    }
}
