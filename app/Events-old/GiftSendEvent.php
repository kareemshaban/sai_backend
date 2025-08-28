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

class GiftSendEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */

    public $data;

    public function __construct($data)
    {
        error_log("GiftSendEvent-Made it");
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    
    public function broadcastOn(): array
    {
        error_log("GiftSendEvent-Entered broadcast on");

        return [
            new PresenceChannel('channel.'.$this->data['chat_room_id']),
        ];
    }

    public function broadcastAs()
    {
        error_log("GiftSendEvent-In broadcast as");
        
        return 'sent.gift';
    }

    public function broadcastWith()
    {
        return [
            'from_user' => $this->data['from_user'],
            'chat_room_id' => $this->data['chat_room_id'],
            'to_user' => $this->data['to_user'],  
            'gift_id' => $this->data['gift_id'], 
            'gift_img' => $this->data['gift_img'], 
            'gift_video' => $this->data['gift_video'],
            'gift_gold' => $this->data['gift_gold'], 
            'gift_count' => $this->data['gift_count'],
            'type' => $this->data['type'],
        ];
    }

}