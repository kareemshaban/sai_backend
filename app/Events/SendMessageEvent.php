<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Message;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SendMessageEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Message $message;

    /**
     * Create a new event instance.
     */
    public function __construct($message)
    {
        $this->message = $message;

        // Log to confirm event initialization
        Log::channel('custom_log')->info("SendMessageEvent initialized with message ID: " . $message->id);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        // Log to confirm broadcast channel info
        Log::channel('custom_log')->info("Broadcasting to private channels: chat-{$this->message->from_id}-{$this->message->to_id} and chat-{$this->message->to_id}-{$this->message->from_id}");

        return [
            new PrivateChannel('chat-' . $this->message->from_id . '-' . $this->message->to_id),
            new PrivateChannel('chat-' . $this->message->to_id . '-' . $this->message->from_id)
        ];
    }

    /**
     * Get the name the event should broadcast as.
     */
    public function broadcastAs()
    {
        return 'friend.message.sent';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith()
    {
        $log = Log::channel('custom_log');

        $name = null;
        $logo = null;
        $user = User::find($this->message->to_id);

        if ($user === null) {
            $name = "deleted";
        } else {
            $name = $user->name;
            $logo = $user->profile_img;
        }

        // Log to confirm message data being sent
        $log->warning("User send message: {$name}");

        return [
            'id' => $this->message->id,
            'created_at' => Carbon::parse($this->message->created_at)->diffForHumans(),
            'chat_id' => $this->message->chat_id,
            'message' => $this->message->message,
            'file' => $this->message->type !== 'text' ? $this->message->file : null,
            'to_id' => $this->message->to_id,
            'from_id' => $this->message->from_id,
            "user_info" => [
                "name" => $name,
                "logo" => $logo,
                'id' => $this->message->from_id,
            ],
            "type" => $this->message->type,
            "statue" => $this->message->statue,
        ];
    }
}
