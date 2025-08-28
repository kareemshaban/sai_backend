<?php

namespace App\Events;

use App\Models\ChatRoomMember;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use App\Models\ChatRoom;
use App\Models\User;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RequestMicEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */

    public  $data;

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
            new PresenceChannel('room.admins.'.$this->data['room_id']),
        ];
    }

    public function broadcastAs()
    {
        error_log("MessageSendEvent-In broadcast as");
        return 'request.mic';
    }

    public function broadcastWith()
    {
        $user = User::find($this->data['user_id']);
        $lang = $user->app_lang;
        //app_lang
        return [
            'user_id' => $this->data['user_id'],
            'refrence_id' => $this->data['refrence_id'],
            'user_name' => $this->data['user_name'],
            'user_img' => $this->data['profile_img'],
            'title' => $lang == 'en' ? "Request mic" : "طلب مايك",
            'description' => $lang == 'en' ? "request for permission to take mic from : ".$this->data['user_name'] : "تم ارسال طلب اذن أخذ مايك من قبل   : ".$this->data['user_name'],
        ]; 
    }

}