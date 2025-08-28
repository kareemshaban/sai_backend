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

class PresenceChannelEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */

    public $data;
    public $channels;
    public $event_name;

    public function __construct($data,$channels,$event_name)
    {

        $this->data = $data;
        $this->event_name = $event_name; 
        $this->channels = $channels;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    
    public function broadcastOn(): array
    {
        
        return [
            
            new PresenceChannel($this->channels),
        
        ];
    }

    public function broadcastAs()
    {
        return $this->event_name;
    }

    public function broadcastWith()
    {
        return $this->data;
    }

}