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

class SendMessageEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

   
    /**
     * Create a new event instance.
     */
    public Message $message;
      
    public function __construct($message)
    {
        $this->message = $message;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
         return[
            new PresenceChannel('chat-'.$this->message->from_id.'-'.$this->message->to_id),
            new PresenceChannel('chat-'.$this->message->to_id.'-'.$this->message->from_id)
        ];
    }
    
    public function broadcastAs()
    {
        return 'friend.message.sent';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->message->id,
            'from_id' => $this->message->from_id,
            'to_id' => $this->message->to_id,
            'chat_id' =>$this->message->chat_id,
            'message' => $this->message->message,
            'type' => $this->message->type,
            'statue' => $this->message->statue,
            'created_at' => $this->message->created_at,
            'updated_at' => $this->message->updated_at,
        ];
    }
    
}
