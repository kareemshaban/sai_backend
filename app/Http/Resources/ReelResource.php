<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\User;
use App\Models\FriendRequest;
use Auth;
use App\Http\Resources\BlockUserResource;
use App\Models\ReelComment;
use App\Models\ReelMention;
use App\Models\ReelLike;
use App\Models\ReelArchive;
use App\Models\ReelView;
use App\Models\ReelShare;
class ReelResource extends JsonResource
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
            'is_save'=>0
        ];
        //var_dump($check);


        $user_id = 0;

        if (Auth::user()){
            $user = Auth::user();
            $user_id = Auth::user()->id;
        }


        if ($user_id != 0) {

          $check['is_save']=ReelArchive::where('user_id',$user_id)->where('reel_id',$id)->count();
          $check['is_like']=ReelLike::where('user_id',$user_id)->where('reel_id',$id)->count();
          $check['is_view']=ReelView::where('user_id',$user_id)->where('reel_id',$id)->count();
          
        }

        return $check;
    }


    public function toArray(Request $request): array
    {
        $is_follower=0;
        $is_following=0;
        $user=Auth::user();
        $mentions=null;
        if($user){
            $mentionedUsers = User::whereIn('id', ReelMention::where('reel_id', $this->id)
    ->pluck('to_id')->all())
    ->get();
    if( count($mentionedUsers)>0)
    $mentions=UserList::collection($mentionedUsers);

      $is_follower = FriendRequest::where('sender_id',auth()->user()->id)
      ->where('reciever_id',$this->user->id)
      ->first() ? 1 : 0;

       $is_following = FriendRequest::where('reciever_id',auth()->user()->id)
      ->where('sender_id',$this->user->id)
      ->first() ? 1 : 0;
        
    
        }
        $check=$this->check($this->id);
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
            "id"=>$this->id,
         'user'=>[
            'id'=>$this->user?$this->user->id :null,
            'name'=>$this->user?$this->user->name :null,
            'logo'=>$this->user?$this->user->profile_img :null,
            'referance_id'=>$this->user?$this->user->reference_id :null,
         ],
         'video' => $this->video,
         'thumb' => $this->thump,
         'created_at' => $this->created_at->diffForHumans(),
         'is_comment'=>$is_comment,
         'count_comments'=>$this->comments->count(),
         'count_views'=>$this->views->count(),
         'count_likes'=>$this->likes ?$this->likes->count():0,
         'count_saves'=>$this->archives?$this->archives->count():0,
         'count_share'=>$this->count_share,
         'description'=>$this->description,
         'location'=>$this->location,
         'link'=>$this->link,
         'tag'=>$this->tag,
         'music'=>$this->music,
'mentions' => $mentions,

         'is_view'=>$check['is_view'],
         'is_like'=>$check['is_like'],
         'is_save'=>$check['is_save'],
          'is_friend'=>$user?$user->is_friend($this->user_id):0,
         'is_follow' => $user?$user->is_follow($this->user_id):0,
         'is_following' => $user?$user->is_following($this->user_id):0,

         'media' => $this->files->map(function ($media) {

            return [
                'id' => $media->id,
                'url' => $media->file,
                'type' => $media->type,
                'thump' => $media->thump,
            ];
        }),
         

        ];
    }
}