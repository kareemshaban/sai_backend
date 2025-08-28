<?php

namespace App\Events;

use App\Models\ChatRoomMember;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SystemChatEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */

    public $data;

    public function __construct($data)
    {
        error_log("MessageSendEvent-Made it");
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    
    public function broadcastOn(): array
    {
        error_log("MessageSendEvent-Entered broadcast on");

        return [
            new PrivateChannel('system-channel'),
        ];
    }

    public function broadcastAs()
    {
        error_log("MessageSendEvent-In broadcast as");
        return 'sent.system.message';
    }

    public function broadcastWith()
    {
        return [
             "message" => $this->data['message'],
             "user_name" =>  $this->data['user_name'],
             "profile_img" => $this->data['profile_img'],
        ];
    }

}