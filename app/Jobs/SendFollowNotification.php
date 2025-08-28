<?php

namespace App\Jobs;

use App\Http\Controllers\Api\HelperController;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendFollowNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected $sender;
    protected $reciever;
    protected $type;
    protected HelperController $helper;

    public function __construct($sender,$reciever,$type,HelperController $helper)
    {
        //
        $this->sender = $sender;
        $this->reciever = $reciever;
        $this->type = $type;
        $this->helper = $helper;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $title = "api.new_follower_title";
        $message = "api.new_follower_message";

        if($this->type == "unfollow")
        {
            $title = "api.unfollower_title";
            $message = "api.unfollower_message";
        }

        $this->helper->sendNotification([
            "title_en" => __($title,[],'en'),
            "title_ar" => __($title,[],'ar'),
            "message_en" => __($message,[],'en')."  ".$this->sender->name,
            "message_ar" =>  __($message,[],'ar')."  ".$this->sender->name,
            "image" => $this->sender->profile_img,
            "type" => "friend",
            "id" => null,
        ],$this->reciever->id);
    }
}
