<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ChatMessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // تحديد المستخدم والمعلومات
        $user = null;
        $name = null;
        $logo = null;
        
        // تحديد المستخدم بناءً على ID المستقبل أو المرسل
        if ($this->to_id == Auth::user()->id) {
            $user = User::find($this->from_id);
        } else {
            $user = User::find($this->to_id);
        }

        // التعامل مع حالة الحذف
        if ($user === null) {
            $name = "deleted";
            $logo = null;
        } else {
            $name = $user->name;
            $logo = $user->profile_img;
        }

        // استرجاع آخر رسالة إن كانت موجودة
        $lastMessage = $this->las_messages()->latest()->first();
        $message = $lastMessage ? $lastMessage->message : null;
        $file = $lastMessage ? $lastMessage->file : null;
        $messageType = $lastMessage ? $lastMessage->type : null;
        $lastMessageTime = $lastMessage ? Carbon::parse($lastMessage->created_at)->diffForHumans() : null;

        return [
            'id' => $this->id,
            'created_at' => Carbon::parse($this->created_at)->format('Y-m-d g:i A'), // تنسيق تاريخ الإنشاء
            'last_message_time' => $lastMessageTime, // وقت الرسالة الأخيرة
            'message' => $message,
            'file' => $file,
            'type' => $messageType,
            'to_id' => $this->to_id == Auth::user()->id ? $this->from_id : $this->to_id,
            "user_info" => [
                "name" => $name,
                "logo" => $logo,
            ],
            'messages_count' => $this->messages->count(),
            'since' => $lastMessageTime, // عرض الوقت منذ الرسالة الأخيرة
        ];
    }
}
