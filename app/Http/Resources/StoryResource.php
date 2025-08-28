<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\User;
use Auth;
use App\Models\StoryComment;
use App\Models\StoryLike;
use App\Models\StoryArchive;
use App\Models\StoryView;
use App\Models\StoryShare;

class StoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function check($id)
    {

        $check = [
            'is_like' => 0,
            'is_view' => 0,
            'is_save' => 0
        ];
        //var_dump($check);


        $user_id = 0;

        if (Auth::user()) {
            $user = Auth::user();
            $user_id = Auth::user()->id;
        }


        if ($user_id != 0) {

            $check['is_like'] = StoryLike::where('user_id', $user_id)->where('story_id', $id)->count();
            $check['is_view'] = Storyview::where('user_id', $user_id)->where('story_id', $id)->count();
        }

        return $check;
    }
    public function toArray(Request $request): array
    {

        $is_comment=0;
        if($this->is_comment==1){
         //check type of allow comment
         if($this->user){

        if($this->user->comment_setting=='all')
        {$is_comment=1;}

        else{

            $user_id=0;
            if (Auth::user()&&$this->user->comment_setting=='private'){
                $user = Auth::user();
                $user_id = Auth::user()->id;
            }
            $is_comment=$this->user->is_friend($user_id);
        }
         }

        }
        return [
            "id" => $this->id,
            'user' => [
                'id' => $this->user ? $this->user->id : null,
                'name' => $this->user ? $this->user->name : null,
                'logo' => $this->user ? $this->user->profile_img : null,
            ],
            'media' => $this->files->map(function ($media) {
                $check=$this->check($media->id);
                $user=Auth::user();

                return [
                    'id' => $media->id,
                    'url' => $media->file,
                    'type' => $media->type,
                    'thump' => $media->thump,
                    'count_comments' => $media->comments->count(),
                    'count_views' => $media->views->count(),
                    'count_share' => $media->count_share,
                    'is_view' => $check['is_view'],
                    'is_like' => $check['is_like'],
                    'is_save' => $check['is_save'],
                    'is_friend'=>$user?$user->is_friend($this->user_id):0,
                    'is_follow' => $user ? $user->is_follow($this->user_id) : 0,
                    'is_following' => $user ? $user->is_following($this->user_id) : 0,
                ];
            }),
            'created_at' => $this->created_at->diffForHumans(),
            'link' => $this->link,
            'location' => $this->location,
            'is_comment' => $is_comment,
            'music' => $this->music,
            'location' => $this->location,
            'tag' => $this->tag,
            'description'=>$this->description,
            'title'=>$this->title,
        ];
    }
}
