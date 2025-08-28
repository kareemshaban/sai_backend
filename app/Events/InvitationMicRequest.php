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


class InvitationMicRequest implements ShouldBroadcast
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
        return 'invitation.mic';
    }

    public function broadcastWith()
    {
        $user = User::find($this->data['user_id']);
        $lang = $user->app_lang;
        
        return [
            'user_id' => $this->data['user_id'],
            'reference_id' => $this->data['reference_id'],
            'chat_room_id' => $this->data['chat_room_id'],
            'user_name' => $this->data['user_name'],
            'profile_img' => $this->data['profile_img'],
            'title' => $lang == 'en' ? "An invitation to accept the microphone" : "دعوة لقبول أخذ المايك",
            'description' =>  $lang == 'en' ? "An invitation to accept the microphone" : "دعوة لقبول أخذ المايك",
        ];
    }

}