<?php

namespace App\Events;

use App\Models\ChatRoomMember;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Queue\SerializesModels;

class GiftSendEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */

    public $data;

    public function __construct($data)
    {
      
        $this->data = $data;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    
    public function broadcastOn(): array
    {
       
         //new PrivateChannel('global.app')
        return [
            new PresenceChannel('channel.'.$this->data['chat_room_id']),
            
        ];
    }

    public function broadcastAs()
    {
   
        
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
            'room_total_gold' => $this->data['room_total_gold'],
            "privilleges" => $this->data['privilleges'],
            "badges" => $this->data['badges'],
        ];
    }

}