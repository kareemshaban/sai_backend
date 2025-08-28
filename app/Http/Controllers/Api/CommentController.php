<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    //
    protected HelperController $helper;

    public function __construct(HelperController $helper)
    {
        $this->helper = $helper;
    }

    public function addComment(Request $request,$post_id)
    {
        $auth_user = Auth::user();

        $validator = Validator::make($request->all(),[
            'comment' => 'required',
        ]);

            if($validator->fails()){
                return $this->helper->sendResponseWithSuccess(null,'validation errors',false);
            }

        $post = Post::where('id',$post_id)->first();

        if($post)
        {
            $comment = Comment::create([
                "comment" => $request->comment,
                "user_id" => $auth_user->id,
                "post_id" => $post->id,
            ]);

            $notify_data = [
                "title_en" => __('api.new_comment',[],'en'),
                "title_ar" => __('api.new_comment',[],'ar'),
                "message_en" => __('api.new_comment_message',[],'en').' '.$auth_user->name,
                "message_ar" =>  __('api.new_comment_message',[],'ar').' '.$auth_user->name,
                "image" => $auth_user->profile_img,
                "type" => "post",
                "id" => $post->id,
            ];

            $this->helper->sendNotification($notify_data,$post->user_id);

        }

        return $this->helper->sendResponseWithSuccess($post != null ? new CommentResource($comment) : null ,'successfully add your comment',true);
    }

    public function editComment(Request $request)
    {

    }

    public function deleteComment($post_id)
    {

    }

    public function getPoatComments($post_id)
    {

    }
}
