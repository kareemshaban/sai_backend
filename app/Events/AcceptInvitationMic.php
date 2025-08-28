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
use App\Models\User;


class AcceptInvitationMic implements ShouldBroadcast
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
   

        return [
            new PresenceChannel('channel.'.$this->data['chat_room_id']),
        //   new PrivateChannel('test') ,
        ];
    }

    public function broadcastAs()
    {
        
        return $this->data['event_name'];
    }

    public function broadcastWith()
    {
        $user = User::find($this->data['user_id']);
        $lang = $user->app_lang;
        
        return [
            'user_id' => $this->data['user_id'],
            'type' => $this->data['type'],
            'refrence_id' => $this->data['refrence_id'],
            'chat_room_id' => $this->data['chat_room_id'],
            'user_name' => $this->data['user_name'],
            'profile_img' => $this->data['profile_img'],
            'mic_id' => $this->data['mic_id'],
            "privileges" => $this->data['privileges'],
        ];
    }

}