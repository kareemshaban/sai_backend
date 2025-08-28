<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class MessageResource extends JsonResource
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
        
        if ($this->to_id == Auth::user()->id) {
            $user = User::find($this->from_id);
            if ($user == null) {
                $name = "deleted";
            } else {
                $name = $user->name;
                $logo = $user->profile_img;
            }
        } else {
            $user = User::find($this->to_id);
            if ($user == null) {
                $name = "deleted";
            } else {
                $name = $user->name;
                $logo = $user->profile_img;
            }
        }
        
        return [
            'id' => $this->id,
            // تحويل قيمة created_at من timestamp إلى Carbon ومن ثم الحصول على الفرق بطريقة قابلة للقراءة (باستخدام 6 أجزاء)
            'created_at' =>($this->created_at)->diffForHumans(null, false, false, 6),
            'chat_id' => $this->chat_id,
            'message' => $this->message,
            // إذا كان نوع الرسالة ليس نصي يتم إرجاع الملف
            'file' => $this->type != 'text' ? $this->file : null,
            'to_id' => $this->to_id,
            'from_id' => $this->from_id,
            "user_info" => [
                "name" => $name,
                "logo" => $logo,
                'id' => $this->from_id,
            ],
            "type" => $this->type,
            "statue" => $this->statue,
        ];
    }
}
