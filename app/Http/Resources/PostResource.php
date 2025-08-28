<?php

namespace App\Http\Resources;
use App\Models\PostLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $is_like = null;
        if(auth()->check())
        {
            $is_like = PostLike::where('user_id',Auth::user()->id)
                                ->where('post_id',$this->id)
                                ->first();
                                
            $is_like =  $is_like != null ? true : false;                   
        }
        return [
          "id" => $this->id,
          "user_info" => [
              "user_id" => $this->user->id,
              "name" => $this->user->name,
              "profile_img" => $this->user->profile_img,
           ],
          "content" => $this->content,
          "images" => $this->attachments->count() > 0 ?  PostAttachmentResource::collection($this->attachments) : [],
          "comments" => $this->comments->count() > 0 ? CommentResource::collection($this->comments) : [],
          "video" => $this->video,
          "video_thumbnail" => $this->video_thumbnail,
          "mention_users" => $this->mentions->count() > 0 ? PostMentionResource::collection($this->mentions) : [], 
          "created_at" => $this->created_at->format('h:i m/y'),
          "likes_count" => $this->likes_count,
          "comment_count" => $this->comments->count(),
          'is_like' => $is_like,
        ];
    }
}