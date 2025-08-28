<?php

namespace App\Events;

use App\Models\ChatRoomMember;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PresenceChannel;
use App\Models\User;


class UpdateMicEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */

    public $data;

    public function __construct($data)
    {
        error_log("UpdateMicEvent-Made it");
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    
    public function broadcastOn(): array
    {
        error_log("UpdateMicEvent-Entered broadcast on");

        return [
            new PresenceChannel('channel.'.$this->data['chat_room_id']),
        //   new PrivateChannel('test') ,
        ];
    }

    public function broadcastAs()
    {
        error_log("UpdateMicEvent-In broadcast as");
        return $this->data['event_name'];
    }

    public function broadcastWith()
    {
        return [
          'chat_room_id' => $this->data['chat_room_id'],
          'mic_id' => $this->data['mic_id'], 
          'status' => $this->data['status'],
        ];
    }

}