<?php

namespace App\Events;

use App\Models\ChatRoomMember;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageEvent implements ShouldBroadcast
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
            new PresenceChannel('channel.'.$this->data['chat_room_id']),
        //   new PrivateChannel('test') ,
        ];
    }

    public function broadcastAs()
    {
        error_log("MessageSendEvent-In broadcast as");
        return 'sent.message';
    }

    public function broadcastWith()
    {
        return [
            'user_id' => $this->data['user_id'],
            'role' => $this->data['role'],
            'refrence_id' => $this->data['refrence_id'],
            'chat_room_id' => $this->data['chat_room_id'],
            'user_name' => $this->data['user_name'],
            'profile_img' => $this->data['profile_img'],
            'message' => $this->data['message'],
            'image' => $this->data['image'],
            'privileges' => $this->data['privileges'],
            'badges' => $this->data['badges'],
        ];
    }

}