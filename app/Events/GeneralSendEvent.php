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

class GeneralSendEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */

    public $data;
    public $channel_name;
    public $event_name;
    public $type;

    public function __construct($data,$channel_name,$event_name,$type)
    {

        $this->data = $data;
        $this->event_name = $event_name; 
        $this->channel_name = $channel_name;
        $this->type = $type;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    
    public function broadcastOn(): array
    {

        if($this->type == "presence")
        {
            return [
                new PresenceChannel($this->channel_name),
            //   new PrivateChannel('test') ,
            ];
        }
        else{
            return [
                new PrivateChannel($this->channel_name),
            //   new PrivateChannel('test') ,
            ];
        }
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