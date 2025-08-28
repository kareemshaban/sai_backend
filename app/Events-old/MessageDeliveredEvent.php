<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Message;


class MessageDeliveredEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Message $conversation;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($conversation)
    {
        //
        error_log("MessageDeliveredEvent-Made it");
        $this->conversation = $conversation;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return new PresenceChannel('chat-'.$this->conversation->chat_id);
    }

    public function broadcastAs()
    {
        return 'friend.message.delivered';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->conversation->id,
            'sender_id' => $this->conversation->from_id,
            'reciever_id' => $this->conversation->to_id,
            'chat_id' =>$this->conversation->chat_id,
            'content' => $this->conversation->message,
            'type' => $this->conversation->type,
            'created_at' => $this->conversation->created_at,
            'updated_at' => $this->conversation->updated_at,
        ];
    }
}
