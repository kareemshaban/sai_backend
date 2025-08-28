<?php

namespace App\Events;

use App\Models\ChatRoomMember;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AddToMemberEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */

    public ChatRoomMember $member;

    public function __construct($member)
    {
        error_log("MessageSendEvent-Made it");
        $this->member = $member;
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
            new PresenceChannel('channel-'.$this->member->chatroom->reference_id),
        ];
    }

    public function broadcastAs()
    {
        error_log("MessageSendEvent-In broadcast as");
        return 'add.member';
    }

    public function broadcastWith()
    {
        return [
            'user_id' => $this->member->user_id,
            'refrence_id' => $this->member->user->reference_id,
            'type'=> $this->member->type,
        ];
    }

}