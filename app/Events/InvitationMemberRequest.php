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


class InvitationMemberRequest implements ShouldBroadcast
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
        return 'invitation.member';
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
            'title' => $lang == 'en' ? "An invitation to become as member" : "دعوة لتصبح عضوا",
            'description' =>  $lang == 'en' ? "Send invitation to become member from : ".$this->data['sender']->name : " تم دعوتك لتصبح عضوا من قبل : ".$this->data['sender']->name,
        ];
    }

}