<?php

namespace App\Events;

use App\Models\ChatRoomMember;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserEvent implements ShouldBroadcast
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
            new PresenceChannel('user.'.$this->data['user_id']),
        //   new PrivateChannel('test') ,
        ];
    }

    public function broadcastAs()
    {
        error_log("MessageSendEvent-In broadcast as");
        return 'update.role';
    }

    public function broadcastWith()
    {
        return [
            'user_id' => $this->data['user_id'],
            'content' => $this->data['content'],
        ];
    }

}