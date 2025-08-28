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

use App\Models\Message;
use App\Models\Chat;

class SendMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, Batchable;

    /**
     * Create a new job instance.
     */
     
     public $from_id;
     public $to_id;
     public $chat_id;
     public $message;

    public function __construct($from_id,$to_id,$chat_id,$message)
    {
       $this->from_id = $from_id;
       $this->to_id = $to_id;
       $this->chat_id = $chat_id;
       $this->message = $message;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        //Notification::send($this->user, new FirebasePushNotification($this->title, $this->body, [$this->user->fcm_token], $this->data));
        
        //chat 
        $chat = Chat::whereIn('from_id',[$this->from_id,$this->to_id])
                         ->whereIn('to_id',[$this->from_id,$this->to_id])
                         ->first();
        if(!$chat)
        {
            $chat = Chat::create([
                "from_id" => $this->from_id,
                "to_id" => $this->to_id,
            ]);
        }
        
        //save message
        $message = Message::create([
            "chat_id" => $this->chat_id,
            'from_id' =>  $this->from_id,
            'to_id' => $this->to_id,
            "message" => $this->message,
        ]);
    }
}