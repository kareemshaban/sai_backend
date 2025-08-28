<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\FirebasePushNotification;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class PushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    /**
     * Create a new job instance.
     */

    public function __construct(public string $title, public string $body, public User $user,public array $data)
    {

    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Notification::send($this->user, new FirebasePushNotification($this->title, $this->body, [$this->user->fcm_token], $this->data));
    }
}
